
<?php

namespace Tests\Feature;

use Tests\TestCase;

class SessionAuditTest extends TestCase
{
    protected function configureValidSession(): void
    {
        config([
            'app.env' => 'testing',
            'session.driver' => 'file',
            'session.lifetime' => 120,
            'session.secure' => false,
            'session.http_only' => true,
            'session.same_site' => 'lax',
        ]);
    }

    public function test_it_passes_with_valid_session_configuration(): void
    {
        $this->configureValidSession();

        $this->artisan('session:audit')
            ->expectsOutput('Laravel Session Audit')
            ->expectsOutput('Session audit completed successfully.')
            ->assertSuccessful();
    }

    public function test_it_detects_missing_session_driver(): void
    {
        $this->configureValidSession();

        config([
            'session.driver' => null,
        ]);

        $this->artisan('session:audit')
            ->expectsOutput('Session audit completed with 1 issue(s).')
            ->assertFailed();
    }

    public function test_it_detects_invalid_session_lifetime(): void
    {
        $this->configureValidSession();

        config([
            'session.lifetime' => 0,
        ]);

        $this->artisan('session:audit')
            ->expectsOutput('Session audit completed with 1 issue(s).')
            ->assertFailed();
    }

    public function test_it_detects_insecure_production_cookie_settings(): void
    {
        $this->configureValidSession();

        config([
            'app.env' => 'production',
            'session.secure' => false,
        ]);

        $this->artisan('session:audit')
            ->expectsOutput('Session audit completed with 1 issue(s).')
            ->assertFailed();
    }

    public function test_it_requires_secure_cookie_for_same_site_none(): void
    {
        $this->configureValidSession();

        config([
            'session.same_site' => 'none',
            'session.secure' => false,
        ]);

        $this->artisan('session:audit')
            ->expectsOutput('Session audit completed with 1 issue(s).')
            ->assertFailed();
    }

    public function test_it_detects_invalid_same_site_configuration(): void
    {
        $this->configureValidSession();

        config([
            'session.same_site' => 'invalid',
        ]);

        $this->artisan('session:audit')
            ->expectsOutput('Session audit completed with 1 issue(s).')
            ->assertFailed();
    }
}
