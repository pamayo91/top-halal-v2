<?php

namespace App\Services\Ai;

use App\Models\Article;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class EditorialWatchService
{
    public function __construct(private readonly EditorialWatchProvider $provider) {}

    /** @return array{report: array<string,mixed>, markdown: string} */
    public function run(array $options): array
    {
        $hours = $this->boundedInt($options['hours'] ?? 48, 1, 168, 'hours');
        $extendedDays = $this->boundedInt($options['extended_days'] ?? 7, 1, 31, 'extended-days');
        $limit = $this->boundedInt($options['limit'] ?? 5, 1, 10, 'limit');
        $minScore = $this->boundedInt($options['min_score'] ?? 75, 0, 100, 'min-score');
        $maxCost = (float) ($options['max_cost'] ?? config('editorial-watch.default_max_cost'));
        if ($maxCost <= 0) throw new InvalidArgumentException('max-cost must be greater than zero.');

        $maxSearches = (int) config('editorial-watch.max_searches');
        $maxOutputTokens = (int) config('editorial-watch.max_output_tokens');
        if ($maxSearches < 1 || $maxOutputTokens < 256) throw new InvalidArgumentException('Editorial watch configuration is invalid.');

        $pricing = (array) config('editorial-watch.pricing');
        $technicalFloor = $maxSearches * (float) $pricing['web_search_call_usd'] + $maxOutputTokens / 1_000_000 * (float) $pricing['output_per_million_usd'];
        if ($technicalFloor > $maxCost) {
            throw new InvalidArgumentException(sprintf('max-cost is below the configured preventive minimum of $%.4F (search calls plus maximum output tokens).', $technicalFloor));
        }

        $started = CarbonImmutable::now('UTC');
        $payload = $this->requestPayload($hours, $extendedDays, $limit, $maxSearches, $maxOutputTokens);
        $response = $this->provider->watch($payload);
        $ended = CarbonImmutable::now('UTC');

        $sourceIndex = $this->sourceIndex($response);
        $decoded = $this->structuredOutput($response);
        $subjects = $this->normalizeSubjects((array) ($decoded['subjects'] ?? []), $sourceIndex, $minScore, $limit);
        $coverage = $this->coverage((array) ($decoded['platform_coverage'] ?? []));
        $usage = $this->usage($response);
        $actions = $this->webActions($response);
        $cost = $this->cost($usage, count($actions), $pricing);

        $report = [
            'schema_version' => 1,
            'experimental' => true,
            'no_business_mutations' => true,
            'started_at' => $started->toIso8601String(),
            'ended_at' => $ended->toIso8601String(),
            'duration_seconds' => $ended->diffInMilliseconds($started) / 1000,
            'periods' => ['primary_hours' => $hours, 'extended_days' => $extendedDays],
            'provider' => 'openai',
            'model' => (string) ($response['model'] ?? config('editorial-watch.model')),
            'response_id' => (string) ($response['id'] ?? ''),
            'prompt_version' => (string) config('editorial-watch.prompt_version'),
            'api_calls' => 1,
            'web_actions' => $actions,
            'sources' => array_values($sourceIndex),
            'source_count' => count($sourceIndex),
            'subjects_distinct' => count($subjects['all']),
            'subjects_retained' => $subjects['retained'],
            'subjects_rejected' => $subjects['rejected'],
            'platform_coverage' => $coverage,
            'usage' => $usage,
            'cost' => $cost,
            'limits' => [
                'requested_max_cost_usd' => $maxCost,
                'max_tool_calls' => $maxSearches,
                'max_output_tokens' => $maxOutputTokens,
                'billing_note' => 'Le plafond est une estimation : les limites techniques bornent les appels et la sortie, mais ne constituent pas une garantie de facturation API.',
            ],
            'limitations' => array_values(array_filter(array_map('strval', (array) ($decoded['limitations'] ?? [])))),
        ];

        return ['report' => $report, 'markdown' => $this->markdown($report)];
    }

    private function requestPayload(int $hours, int $extendedDays, int $limit, int $maxSearches, int $maxOutputTokens): array
    {
        $prompt = File::get(resource_path('prompts/editorial-watch-v1.md'));
        $families = collect((array) config('editorial-watch.source_families'))->map(fn ($names, $family) => $family.': '.implode(', ', $names))->implode("\n");
        $articles = $this->existingArticleTitles();
        $context = "Période principale : dernières {$hours} heures. Fenêtre secondaire : {$extendedDays} jours. Retenir au plus {$limit} sujets.\n\nFamilles de sources à tenter :\n{$families}\n\nTitres V2 déjà publiés à ne pas modifier (lecture seule, utile uniquement pour le risque de doublon) :\n".($articles ? implode("\n", $articles) : 'Aucun titre disponible.');

        return [
            'model' => (string) config('editorial-watch.model'),
            'instructions' => $prompt,
            'input' => $context,
            'tools' => [[
                'type' => 'web_search',
                'external_web_access' => true,
                'search_context_size' => 'low',
            ]],
            'tool_choice' => 'required',
            'max_tool_calls' => $maxSearches,
            'max_output_tokens' => $maxOutputTokens,
            'reasoning' => ['effort' => 'low'],
            'include' => ['web_search_call.action.sources'],
            'store' => false,
            'text' => ['format' => ['type' => 'json_schema', 'name' => 'editorial_watch', 'strict' => true, 'schema' => $this->schema()]],
        ];
    }

    private function schema(): array
    {
        $subject = ['type' => 'object', 'additionalProperties' => false, 'required' => ['title', 'category', 'factual_summary', 'event_date', 'source_urls', 'confirmed_information', 'verification_needed', 'original_angle', 'top_halal_value', 'research_leads', 'illustration', 'internal_linking', 'duplicate_risk', 'score', 'confidence', 'recommendation', 'platform_families'], 'properties' => [
            'title' => ['type' => 'string'], 'category' => ['type' => 'string'], 'factual_summary' => ['type' => 'string'], 'event_date' => ['type' => ['string', 'null']], 'source_urls' => ['type' => 'array', 'items' => ['type' => 'string']], 'confirmed_information' => ['type' => 'array', 'items' => ['type' => 'string']], 'verification_needed' => ['type' => 'array', 'items' => ['type' => 'string']], 'original_angle' => ['type' => 'string'], 'top_halal_value' => ['type' => 'string'], 'research_leads' => ['type' => 'array', 'items' => ['type' => 'string']], 'illustration' => ['type' => 'string'], 'internal_linking' => ['type' => 'string'], 'duplicate_risk' => ['type' => 'string'], 'score' => ['type' => 'object', 'additionalProperties' => false, 'required' => ['relevance', 'reader_value', 'freshness', 'seo'], 'properties' => ['relevance' => ['type' => 'integer'], 'reader_value' => ['type' => 'integer'], 'freshness' => ['type' => 'integer'], 'seo' => ['type' => 'integer']]], 'confidence' => ['type' => 'string'], 'recommendation' => ['type' => 'string'], 'platform_families' => ['type' => 'array', 'items' => ['type' => 'string']],
        ]];
        return ['type' => 'object', 'additionalProperties' => false, 'required' => ['subjects', 'platform_coverage', 'limitations'], 'properties' => [
            'subjects' => ['type' => 'array', 'items' => $subject],
            'platform_coverage' => ['type' => 'array', 'items' => ['type' => 'object', 'additionalProperties' => false, 'required' => ['family', 'research_attempted', 'results_obtained', 'accessible_content', 'retained_sources', 'restrictions'], 'properties' => ['family' => ['type' => 'string'], 'research_attempted' => ['type' => 'boolean'], 'results_obtained' => ['type' => 'integer'], 'accessible_content' => ['type' => 'integer'], 'retained_sources' => ['type' => 'integer'], 'restrictions' => ['type' => 'array', 'items' => ['type' => 'string']]]]],
            'limitations' => ['type' => 'array', 'items' => ['type' => 'string']],
        ]];
    }

    private function structuredOutput(array $response): array
    {
        foreach ((array) ($response['output'] ?? []) as $item) foreach ((array) ($item['content'] ?? []) as $content) {
            if (($content['type'] ?? null) !== 'output_text' || ! is_string($content['text'] ?? null)) continue;
            $decoded = json_decode($content['text'], true);
            if (is_array($decoded)) return $decoded;
        }
        throw new RuntimeException('OpenAI returned no valid structured editorial output.');
    }

    private function sourceIndex(array $response): array
    {
        $found = [];
        $add = function (mixed $source, string $access) use (&$found): void {
            $url = is_array($source) ? (string) ($source['url'] ?? '') : (string) $source;
            $normalized = $this->url($url); if (! $normalized) return;
            $host = strtolower((string) preg_replace('/^www\./', '', (string) parse_url($normalized, PHP_URL_HOST)));
            $found[$normalized] = array_filter(['url' => $normalized, 'title' => is_array($source) ? ($source['title'] ?? null) : null, 'domain' => $host, 'access_level' => $access, 'consulted_at' => now('UTC')->toIso8601String()]);
        };
        foreach ((array) ($response['output'] ?? []) as $item) {
            if (($item['type'] ?? null) === 'web_search_call') foreach ((array) data_get($item, 'action.sources', []) as $source) $add($source, 'consulted_by_openai');
            foreach ((array) ($item['content'] ?? []) as $content) foreach ((array) ($content['annotations'] ?? []) as $annotation) if (($annotation['type'] ?? null) === 'url_citation') $add($annotation, 'cited_by_openai');
        }
        return $found;
    }

    private function normalizeSubjects(array $raw, array $sourceIndex, int $minScore, int $limit): array
    {
        $all = []; $seen = [];
        foreach ($raw as $item) {
            if (! is_array($item) || ! filled($item['title'] ?? null)) continue;
            $urls = array_values(array_unique(array_filter(array_map(fn ($url) => $this->url((string) $url), (array) ($item['source_urls'] ?? [])))));
            $sources = array_values(array_filter(array_map(fn ($url) => $sourceIndex[$url] ?? null, $urls)));
            $key = Str::slug(Str::ascii((string) $item['title']));
            $urlKey = implode('|', $urls);
            if ($key === '' || isset($seen[$key]) || ($urlKey !== '' && isset($seen[$urlKey]))) continue;
            $seen[$key] = true; if ($urlKey !== '') $seen[$urlKey] = true;
            $domains = array_values(array_unique(array_filter(array_column($sources, 'domain'))));
            $primary = count(array_intersect($domains, (array) config('editorial-watch.primary_domains')));
            $reliability = min(25, count($domains) * 10 + ($primary ? 5 : 0));
            $score = (array) ($item['score'] ?? []);
            $breakdown = ['relevance' => $this->score($score['relevance'] ?? 0, 30), 'source_reliability' => $reliability, 'reader_value' => $this->score($score['reader_value'] ?? 0, 20), 'freshness' => $this->score($score['freshness'] ?? 0, 15), 'seo' => $this->score($score['seo'] ?? 0, 10)];
            $total = array_sum($breakdown); $corroborated = count($domains) >= 2;
            $item['sources'] = $sources; unset($item['source_urls']);
            $item['score'] = $breakdown + ['total' => $total, 'explanation' => $corroborated ? 'Au moins deux domaines réellement renvoyés par la recherche API.' : 'Sujet bloqué : moins de deux domaines indépendants réellement renvoyés par la recherche API.'];
            $item['source_check_passed'] = $corroborated;
            $item['retained'] = $corroborated && $total >= $minScore;
            if (! $item['retained']) $item['recommendation'] = $corroborated ? 'abandon' : 'recherche_complementaire';
            $all[] = $item;
        }
        usort($all, fn ($a, $b) => $b['score']['total'] <=> $a['score']['total']);
        $retained = array_values(array_slice(array_filter($all, fn ($subject) => $subject['retained']), 0, $limit));
        $retainedTitles = array_flip(array_column($retained, 'title'));
        $rejected = array_values(array_map(fn ($subject) => ['title' => $subject['title'], 'reason' => $subject['retained'] ? 'Limite de sujets atteinte.' : $subject['score']['explanation']], array_filter($all, fn ($subject) => ! isset($retainedTitles[$subject['title']]))));
        return compact('all', 'retained', 'rejected');
    }

    private function coverage(array $raw): array
    {
        $allowed = array_keys((array) config('editorial-watch.source_families')); $out = [];
        foreach ($raw as $row) if (is_array($row) && in_array($row['family'] ?? null, $allowed, true)) $out[] = ['family' => $row['family'], 'research_attempted' => (bool) ($row['research_attempted'] ?? false), 'results_obtained' => max(0, (int) ($row['results_obtained'] ?? 0)), 'accessible_content' => max(0, (int) ($row['accessible_content'] ?? 0)), 'retained_sources' => max(0, (int) ($row['retained_sources'] ?? 0)), 'restrictions' => array_values(array_map('strval', (array) ($row['restrictions'] ?? [])))];
        foreach (array_diff($allowed, array_column($out, 'family')) as $family) $out[] = ['family' => $family, 'research_attempted' => false, 'results_obtained' => 0, 'accessible_content' => 0, 'retained_sources' => 0, 'restrictions' => ['Aucune recherche effectivement confirmée par la sortie structurée.']];
        return $out;
    }

    private function usage(array $response): array
    {
        $usage = (array) ($response['usage'] ?? []); $in = (array) ($usage['input_tokens_details'] ?? []); $out = (array) ($usage['output_tokens_details'] ?? []);
        return ['input_tokens' => (int) ($usage['input_tokens'] ?? 0), 'cached_input_tokens' => (int) ($in['cached_tokens'] ?? 0), 'output_tokens' => (int) ($usage['output_tokens'] ?? 0), 'reasoning_tokens' => (int) ($out['reasoning_tokens'] ?? 0)];
    }

    private function webActions(array $response): array
    {
        return array_values(array_map(fn ($item) => ['type' => data_get($item, 'action.type', 'unknown'), 'query' => data_get($item, 'action.query')], array_filter((array) ($response['output'] ?? []), fn ($item) => ($item['type'] ?? null) === 'web_search_call')));
    }

    private function cost(array $usage, int $calls, array $pricing): array
    {
        $input = max(0, $usage['input_tokens'] - $usage['cached_input_tokens']) / 1_000_000 * (float) $pricing['input_per_million_usd'];
        $cached = $usage['cached_input_tokens'] / 1_000_000 * (float) $pricing['cached_input_per_million_usd'];
        $output = $usage['output_tokens'] / 1_000_000 * (float) $pricing['output_per_million_usd'];
        $web = $calls * (float) $pricing['web_search_call_usd'];
        return ['observed_usage' => true, 'estimated_usd' => round($input + $cached + $output + $web, 6), 'components_usd' => ['input' => round($input, 6), 'cached_input' => round($cached, 6), 'output' => round($output, 6), 'web_search_calls' => round($web, 6)], 'pricing_reference' => $pricing['reference_url'], 'pricing_consulted_on' => $pricing['consulted_on'], 'invoice_amount' => null, 'note' => 'Estimation calculée sur les usages API retournés et la tarification de référence ; ce n’est pas une facture vérifiée.'];
    }

    private function markdown(array $r): string
    {
        $lines = ['# Veille éditoriale expérimentale', '', '> Exécution CLI sans écriture métier. Les sources restent des données de recherche à vérifier humainement.', '', '## Synthèse', '', '- Début : '.$r['started_at'].' ; fin : '.$r['ended_at'].' ; durée : '.$r['duration_seconds'].' s.', '- Modèle : `'.$r['model'].'` ; prompt : `'.$r['prompt_version'].'` ; réponse : `'.$r['response_id'].'`.', '- Appels API : '.$r['api_calls'].' ; actions web observées : '.count($r['web_actions']).' ; sources API : '.$r['source_count'].'.', '- Sujets distincts : '.$r['subjects_distinct'].' ; retenus : '.count($r['subjects_retained']).' ; écartés : '.count($r['subjects_rejected']).'.', '- Tokens : entrée '.$r['usage']['input_tokens'].', cache '.$r['usage']['cached_input_tokens'].', sortie '.$r['usage']['output_tokens'].', raisonnement '.$r['usage']['reasoning_tokens'].'.', '- Coût estimé : $'.number_format($r['cost']['estimated_usd'], 6, '.', '').' (référence '.$r['cost']['pricing_consulted_on'].').', '', '## Sujets retenus', ''];
        if (! $r['subjects_retained']) $lines[] = 'Aucun sujet suffisamment corroboré et pertinent n’a été retenu.';
        foreach ($r['subjects_retained'] as $subject) { $lines[] = '### '.$subject['title']; $lines[] = ''; $lines[] = '- Catégorie : '.$subject['category'].' ; événement : '.($subject['event_date'] ?: 'non déterminé').'.'; $lines[] = '- Résumé : '.$subject['factual_summary']; $lines[] = '- Sources : '.implode(', ', array_map(fn ($s) => '['.($s['title'] ?? $s['domain']).']('.$s['url'].')', $subject['sources'])); $lines[] = '- Confirmé : '.implode(' ; ', $subject['confirmed_information']); $lines[] = '- À vérifier : '.implode(' ; ', $subject['verification_needed']); $lines[] = '- Angle : '.$subject['original_angle']; $lines[] = '- Valeur Top Halal : '.$subject['top_halal_value']; $lines[] = '- Score : '.$subject['score']['total'].'/100 (pertinence '.$subject['score']['relevance'].'/30, fiabilité '.$subject['score']['source_reliability'].'/25, valeur '.$subject['score']['reader_value'].'/20, fraîcheur '.$subject['score']['freshness'].'/15, SEO '.$subject['score']['seo'].'/10).'; $lines[] = '- Confiance : '.$subject['confidence'].' ; recommandation : '.$subject['recommendation'].'.'; $lines[] = ''; }
        $lines[] = '## Couverture des plateformes'; $lines[] = ''; $lines[] = '| Famille | Recherche | Résultats | Accessibles | Retenues | Restrictions |'; $lines[] = '| --- | ---: | ---: | ---: | ---: | --- |'; foreach ($r['platform_coverage'] as $row) $lines[] = '| '.$row['family'].' | '.($row['research_attempted'] ? 'oui' : 'non').' | '.$row['results_obtained'].' | '.$row['accessible_content'].' | '.$row['retained_sources'].' | '.str_replace('|', '\\|', implode('; ', $row['restrictions'])).' |';
        $lines[] = ''; $lines[] = '## Limites'; $lines[] = ''; foreach ($r['limitations'] as $limitation) $lines[] = '- '.$limitation; $lines[] = '- '.$r['limits']['billing_note']; return implode("\n", $lines)."\n";
    }

    private function existingArticleTitles(): array { return Schema::hasTable('articles') ? Article::query()->where('status', 'published')->orderByDesc('published_at')->limit(100)->pluck('title')->map(fn ($title) => (string) $title)->all() : []; }
    private function url(string $url): ?string { $url = trim($url); if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) return null; return rtrim($url, '/'); }
    private function score(mixed $value, int $max): int { return min($max, max(0, (int) $value)); }
    private function boundedInt(mixed $value, int $min, int $max, string $name): int { if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < $min || (int) $value > $max) throw new InvalidArgumentException("{$name} must be between {$min} and {$max}."); return (int) $value; }
}
