
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AuditSession extends Command
{
    protected $signature = 'session:audit';

    protected $description = 'Audit Laravel session configuration';

    public function handle(): int
    {
        $config = config('session', []);
        $environment = config('app.env', 'unknown');

        $issues = 0;
        $results = [];

        $this->info('Laravel Session Audit');
        $this->newLine();

        $this->line("Environment: {$environment}");
        $this->newLine();

        $driver = $config['driver'] ?? null;

        if (! is_string($driver) || trim($driver) === '') {
            $results[] = ['Session Driver', 'Missing or invalid'];
            $issues++;
        } else {
            $results[] = ['Session Driver', $driver];
        }

        $lifetime = $config['lifetime'] ?? null;

        if (! is_numeric($lifetime) || (float) $lifetime <= 0) {
            $results[] = ['Session Lifetime', 'Invalid'];
            $issues++;
        } else {
            $results[] = ['Session Lifetime', 'Passed'];
        }

        $secure = $config['secure'] ?? false;
        $httpOnly = $config['http_only'] ?? false;
        $sameSite = $config['same_site'] ?? null;

        if ($environment === 'production') {
            if ($secure !== true) {
                $results[] = ['Secure Cookie', 'Warning: Not enabled'];
                $issues++;
            } else {
                $results[] = ['Secure Cookie', 'Passed'];
            }
        } else {
            $results[] = [
                'Secure Cookie',
                $secure === true ? 'Enabled' : 'Not enabled',
            ];
        }

        if ($httpOnly !== true) {
            $results[] = ['HTTP-only Cookie', 'Warning: Not enabled'];
            $issues++;
        } else {
            $results[] = ['HTTP-only Cookie', 'Passed'];
        }

        $allowedSameSite = ['lax', 'strict', 'none', null];

        if (! in_array($sameSite, $allowedSameSite, true)) {
            $results[] = ['SameSite Cookie', 'Invalid'];
            $issues++;
        } elseif ($sameSite === 'none' && $secure !== true) {
            $results[] = [
                'SameSite Cookie',
                'Warning: Secure cookie required',
            ];
            $issues++;
        } else {
            $results[] = ['SameSite Cookie', 'Passed'];
        }

        $this->table(['Setting', 'Status'], $results);

        $this->newLine();

        if ($issues > 0) {
            $this->error(
                "Session audit completed with {$issues} issue(s)."
            );

            return self::FAILURE;
        }

        $this->info('Session audit completed successfully.');

        return self::SUCCESS;
    }
}
