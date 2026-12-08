
# Laravel Session Audit

A practical Laravel Artisan command for inspecting session configuration and identifying common session security and configuration issues.

## Features

- Inspect the configured session driver.
- Check session lifetime settings.
- Validate SameSite cookie configuration.
- Check secure cookie settings in production.
- Check HTTP-only cookie configuration.
- Detect invalid or missing session settings.
- Report configuration issues without exposing sensitive values.

## Requirements

- PHP 8.2 or later
- Laravel 11, 12, or 13

## Installation

Copy the command file into:

`app/Console/Commands/AuditSession.php`

Laravel automatically discovers commands inside the `app/Console/Commands` directory.

No additional package is required.

## Usage

### Run the session audit

```bash
php artisan session:audit
```

## What It Checks

### Session Driver

Checks whether a session driver is configured.

Laravel supports file, cookie, database, Redis, Memcached, DynamoDB, and array drivers. Custom drivers are also possible.

### Session Lifetime

Checks whether the configured session lifetime is a positive number.

### Secure Cookie

Checks whether session cookies use HTTPS-only protection in production.

### HTTP-only Cookie

Checks whether JavaScript access to the session cookie is disabled.

### SameSite Cookie

Checks whether the configured SameSite value is valid.

If SameSite is set to `none`, the secure cookie setting must also be enabled.

## Example Output

```text
Laravel Session Audit

Environment: production

Setting              Status
Session Driver       database
Session Lifetime     Passed
Secure Cookie        Passed
HTTP-only Cookie     Passed
SameSite Cookie      Passed

Session audit completed successfully.
```

Actual results depend on the application's session configuration.

## Exit Codes

- `0`: No detected configuration issues.
- `1`: One or more issues were detected.

## Common Problems

### Users are logged out unexpectedly

Review session lifetime, cookie domain, and session storage configuration.

### Session data is not persistent

Check whether the application is using the array driver. This driver does not persist session data between requests.

### Session cookie is not sent over HTTPS

Check the secure cookie setting and the application's HTTPS configuration.

### Database session errors

Verify the sessions table and database connection.

### Redis session errors

Check Redis connectivity and the configured session connection.

## Important Notes

- The command inspects Laravel's loaded session configuration.
- It does not modify session settings.
- It does not read or expose session contents.
- It does not verify actual browser cookie behavior.
- It does not test database or Redis connectivity.
- Custom session drivers may require additional manual checks.

## Testing

Run the feature tests:

```bash
php artisan test --filter=SessionAuditTest
```

## Project Structure

```text
app/
└── Console/
    └── Commands/
        └── AuditSession.php

tests/
└── Feature/
    └── SessionAuditTest.php
```

## References

- [Laravel Session Documentation](https://laravel.com/docs/13.x/session)
- [Laravel Configuration Documentation](https://laravel.com/docs/13.x/configuration)

## License

MIT
