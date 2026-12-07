<?php

namespace Tests\Feature;

use Tests\TestCase;

class CanonicaliseFrontControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('app.url', 'https://top-halal.fr');
    }

    public function test_it_redirects_an_explicit_index_php_get_to_the_clean_canonical_url(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'GET /index.php/restos/lille?page=2 HTTP/1.1',
            'REQUEST_URI' => '/index.php/restos/lille?page=2',
        ])->get('/index.php/restos/lille?page=2')
            ->assertStatus(301)
            ->assertRedirect('https://top-halal.fr/restos/lille?page=2');
    }

    public function test_it_collapses_repeated_front_controller_prefixes_and_a_trailing_slash(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'GET /index.php/index.php/restos/lille/ HTTP/1.1',
            'REQUEST_URI' => '/index.php/index.php/restos/lille/',
        ])->get('/index.php/index.php/restos/lille/')
            ->assertStatus(301)
            ->assertRedirect('https://top-halal.fr/restos/lille');
    }

    public function test_it_redirects_the_explicit_front_controller_root_to_the_site_root(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'HEAD /index.php/ HTTP/1.1',
            'REQUEST_URI' => '/index.php/',
        ])->call('HEAD', '/index.php/')
            ->assertStatus(301)
            ->assertRedirect('https://top-halal.fr/');
    }

    public function test_it_rejects_unsafe_prefixed_requests_before_routing_or_mutation(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'POST /index.php/contact HTTP/1.1',
            'REQUEST_URI' => '/index.php/contact',
        ])->post('/index.php/contact', ['email' => 'visitor@example.test'])
            ->assertNotFound()
            ->assertHeaderMissing('Location');
    }

    public function test_it_rejects_other_unsafe_prefixed_requests_without_redirecting_them(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'PUT /index.php/contact HTTP/1.1',
            'REQUEST_URI' => '/index.php/contact',
        ])->call('PUT', '/index.php/contact', ['message' => 'must not be replayed'])
            ->assertNotFound()
            ->assertHeaderMissing('Location');
    }

    public function test_it_provides_an_application_fallback_for_the_configured_www_host(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'GET /restos/lille HTTP/1.1',
            'REQUEST_URI' => '/restos/lille',
            'HTTP_HOST' => 'www.top-halal.fr',
        ])->get('https://www.top-halal.fr/restos/lille')
            ->assertStatus(301)
            ->assertRedirect('https://top-halal.fr/restos/lille');
    }

    public function test_it_does_not_treat_an_internal_front_controller_rewrite_as_a_client_request(): void
    {
        $this->withServerVariables([
            'THE_REQUEST' => 'GET /restos/lille HTTP/1.1',
            'REQUEST_URI' => '/restos/lille',
            'SCRIPT_NAME' => '/index.php',
        ])->get('/restos/lille')->assertStatus(404);
    }
}
