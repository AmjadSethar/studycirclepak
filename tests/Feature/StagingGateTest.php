<?php

namespace Tests\Feature;

use Tests\TestCase;

class StagingGateTest extends TestCase
{
    public function test_site_is_open_when_no_staging_password_is_set(): void
    {
        config(['app.staging_password' => null]);

        $this->get('/about')->assertOk()->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_staging_password_locks_the_whole_site(): void
    {
        config(['app.staging_user' => 'team', 'app.staging_password' => 's3cret-pass']);

        $this->get('/about')->assertStatus(401)->assertHeader('WWW-Authenticate');
        $this->get('/about', ['PHP_AUTH_USER' => 'team', 'PHP_AUTH_PW' => 'wrong'])->assertStatus(401);
        $this->withServerVariables(['PHP_AUTH_USER' => 'team', 'PHP_AUTH_PW' => 's3cret-pass'])->get('/about')->assertOk();
        // The health check stays open for uptime monitors.
        $this->get('/up')->assertOk();
    }

    public function test_staging_environment_is_hidden_from_search_engines(): void
    {
        $this->app['env'] = 'staging';

        $this->get('/about')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
