<?php

namespace Tests\Feature;

use App\Services\Ai\EditorialWatchProvider;
use App\Services\Ai\EditorialWatchService;
use App\Services\Ai\OpenAiEditorialWatchProvider;
use App\Services\Ai\UnavailableEditorialWatchProvider;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class EditorialWatchCommandTest extends TestCase
{
    use DatabaseMigrations;

    protected function tearDown(): void
    {
        Storage::disk('local')->deleteDirectory('editorial-watch');
        parent::tearDown();
    }

    public function test_valid_watch_writes_private_reports_without_business_mutation(): void
    {
        $before = DB::table('articles')->count();
        $this->fake($this->response($this->subject(['https://www.service-public.fr/actualite/test', 'https://www.insee.fr/fr/test'])));
        $this->artisan('editorial:watch', ['--dry-run' => true, '--json' => true])->assertSuccessful();
        $this->assertSame($before, DB::table('articles')->count());
        $files = Storage::disk('local')->allFiles('editorial-watch');
        $this->assertCount(2, $files);
        $json = collect($files)->first(fn ($file) => str_ends_with($file, '.json'));
        $report = json_decode(Storage::disk('local')->get($json), true);
        $this->assertTrue($report['no_business_mutations']);
        $this->assertSame(1, $report['api_calls']);
        $this->assertCount(1, $report['subjects_retained']);
        $this->assertSame(25, $report['subjects_retained'][0]['score']['source_reliability']);
        $this->assertSame(0.03724, $report['cost']['estimated_usd']);
    }

    public function test_uncorroborated_or_invented_source_is_not_retained(): void
    {
        $this->fake($this->response($this->subject(['https://invented.example/not-returned'])));
        $result = app(EditorialWatchService::class)->run([])['report'];
        $this->assertCount(0, $result['subjects_retained']);
        $this->assertSame('Sujet bloqué : moins de deux domaines indépendants réellement renvoyés par la recherche API.', $result['subjects_rejected'][0]['reason']);
    }

    public function test_absence_of_returned_sources_blocks_a_candidate(): void
    {
        $response = $this->response($this->subject(['https://www.service-public.fr/actualite/test']));
        $response['output'][0]['action']['sources'] = [];
        $response['output'][1]['content'][0]['annotations'] = [];
        $this->fake($response);
        $report = app(EditorialWatchService::class)->run([])['report'];
        $this->assertSame(0, $report['source_count']);
        $this->assertCount(0, $report['subjects_retained']);
    }

    public function test_malformed_response_fails_without_writing_report(): void
    {
        $this->fake(['id' => 'resp_bad', 'model' => 'test', 'output' => [], 'usage' => []]);
        $this->artisan('editorial:watch')->assertFailed();
        $this->assertSame([], Storage::disk('local')->allFiles('editorial-watch'));
    }

    public function test_missing_key_provider_fails_safely(): void
    {
        $this->app->instance(EditorialWatchProvider::class, new UnavailableEditorialWatchProvider);
        $this->artisan('editorial:watch')->expectsOutputToContain('OPENAI_API_KEY')->assertFailed();
    }

    public function test_request_has_bounded_searches_and_output_tokens(): void
    {
        $captured = new \stdClass;
        $this->app->instance(EditorialWatchProvider::class, new class($captured) implements EditorialWatchProvider {
            public function __construct(private \stdClass $captured) {}
            public function watch(array $request): array { $this->captured->request = $request; return EditorialWatchCommandTest::fixtureResponse(); }
        });
        app(EditorialWatchService::class)->run([]);
        $this->assertSame(config('editorial-watch.max_searches'), $captured->request['max_tool_calls']);
        $this->assertSame(config('editorial-watch.max_output_tokens'), $captured->request['max_output_tokens']);
        $this->assertSame('required', $captured->request['tool_choice']);
    }

    public function test_duplicate_candidates_are_grouped_into_one_subject(): void
    {
        $response = $this->response($this->subject(['https://www.service-public.fr/actualite/test', 'https://www.insee.fr/fr/test']));
        $decoded = json_decode($response['output'][1]['content'][0]['text'], true);
        $decoded['subjects'][] = $decoded['subjects'][0];
        $response['output'][1]['content'][0]['text'] = json_encode($decoded, JSON_UNESCAPED_SLASHES);
        $this->fake($response);
        $this->assertSame(1, app(EditorialWatchService::class)->run([])['report']['subjects_distinct']);
    }

    public function test_quota_and_timeout_errors_are_sanitized(): void
    {
        config(['services.openai.api_key' => 'test-secret']);
        Http::fake(['https://api.openai.com/v1/responses' => Http::response(['error' => ['message' => 'quota exhausted']], 429)]);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('quota or rate limit');
        (new OpenAiEditorialWatchProvider)->watch(['model' => 'test']);
    }

    public function test_connection_timeout_is_sanitized(): void
    {
        config(['services.openai.api_key' => 'test-secret']);
        Http::fake(fn () => throw new ConnectionException('raw transport detail'));
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('timed out or could not connect');
        (new OpenAiEditorialWatchProvider)->watch(['model' => 'test']);
    }

    public static function fixtureResponse(): array
    {
        $subject = ['title' => 'Sujet de veille vérifié', 'category' => 'halal', 'factual_summary' => 'Résumé factuel.', 'event_date' => '2026-12-10', 'source_urls' => ['https://www.service-public.fr/actualite/test', 'https://www.insee.fr/fr/test'], 'confirmed_information' => ['Fait confirmé.'], 'verification_needed' => [], 'original_angle' => 'Angle original.', 'top_halal_value' => 'Valeur ajoutée.', 'research_leads' => [], 'illustration' => 'Illustration sans génération.', 'internal_linking' => 'Aucun lien vérifié.', 'duplicate_risk' => 'Faible.', 'score' => ['relevance' => 30, 'reader_value' => 20, 'freshness' => 15, 'seo' => 10], 'confidence' => 'élevée', 'recommendation' => 'nouvel_article', 'platform_families' => ['primary_institutions']];
        $text = json_encode(['subjects' => [$subject], 'platform_coverage' => [], 'limitations' => ['Fixture de test.']], JSON_UNESCAPED_SLASHES);
        return ['id' => 'resp_test', 'model' => 'gpt-6.2-astra', 'usage' => ['input_tokens' => 1000, 'input_tokens_details' => ['cached_tokens' => 100], 'output_tokens' => 500, 'output_tokens_details' => ['reasoning_tokens' => 40]], 'output' => [
            ['type' => 'web_search_call', 'action' => ['type' => 'search', 'query' => 'test', 'sources' => [['url' => 'https://www.service-public.fr/actualite/test', 'title' => 'Service Public'], ['url' => 'https://www.insee.fr/fr/test', 'title' => 'INSEE']]]],
            ['type' => 'message', 'content' => [['type' => 'output_text', 'text' => $text, 'annotations' => [['type' => 'url_citation', 'url' => 'https://www.service-public.fr/actualite/test', 'title' => 'Service Public'], ['type' => 'url_citation', 'url' => 'https://www.insee.fr/fr/test', 'title' => 'INSEE']]]]],
        ]];
    }

    private function fake(array $response): void
    {
        $this->app->instance(EditorialWatchProvider::class, new class($response) implements EditorialWatchProvider {
            public function __construct(private array $response) {}
            public function watch(array $request): array { return $this->response; }
        });
    }

    private function response(array $subject): array
    {
        $text = json_encode(['subjects' => [$subject], 'platform_coverage' => [], 'limitations' => ['Fixture de test.']], JSON_UNESCAPED_SLASHES);
        return ['id' => 'resp_test', 'model' => 'gpt-6.2-astra', 'usage' => ['input_tokens' => 1000, 'input_tokens_details' => ['cached_tokens' => 100], 'output_tokens' => 500, 'output_tokens_details' => ['reasoning_tokens' => 40]], 'output' => [
            ['type' => 'web_search_call', 'action' => ['type' => 'search', 'query' => 'test', 'sources' => [['url' => 'https://www.service-public.fr/actualite/test', 'title' => 'Service Public'], ['url' => 'https://www.insee.fr/fr/test', 'title' => 'INSEE']]]],
            ['type' => 'message', 'content' => [['type' => 'output_text', 'text' => $text, 'annotations' => [['type' => 'url_citation', 'url' => 'https://www.service-public.fr/actualite/test', 'title' => 'Service Public'], ['type' => 'url_citation', 'url' => 'https://www.insee.fr/fr/test', 'title' => 'INSEE']]]]],
        ]];
    }

    private function subject(array $urls): array
    {
        return ['title' => 'Sujet de veille vérifié', 'category' => 'halal', 'factual_summary' => 'Résumé factuel.', 'event_date' => '2026-12-10', 'source_urls' => $urls, 'confirmed_information' => ['Fait confirmé.'], 'verification_needed' => [], 'original_angle' => 'Angle original.', 'top_halal_value' => 'Valeur ajoutée.', 'research_leads' => [], 'illustration' => 'Illustration sans génération.', 'internal_linking' => 'Aucun lien vérifié.', 'duplicate_risk' => 'Faible.', 'score' => ['relevance' => 30, 'reader_value' => 20, 'freshness' => 15, 'seo' => 10], 'confidence' => 'élevée', 'recommendation' => 'nouvel_article', 'platform_families' => ['primary_institutions']];
    }
}
