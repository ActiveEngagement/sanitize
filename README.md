# Sanitize

A collection of classes used to sanitize common inputs like email addresses, phone numbers, and zip codes.

## Installation

```bash
composer require actengage/sanitize
```

## Basic Usage

```php
use Actengage\Sanitize\Facades\Sanitize;

Sanitize::email(' JOHN.doe @gmail.com '); // johndoe@gmail.com
Sanitize::phone('(888) 123-1234'); // 8881231234
Sanitize::zip('12345'); // 12345
```

## Attribute Casts

You can cast Eloquent attributes as sanitized values.

```php
use Actengage\Sanitize\Casts\Email;
use Actengage\Sanitize\Casts\Phone;
use Actengage\Sanitize\Casts\Zip;

class User extends Model
{
    protected $guarded = [];

    protected $casts = [
        'email' => Email::class,
        'phone' => Phone::class,
        'zip' => Zip::class,
    ];
}

$user = User::create([
    'email' => ' john.doe@gmail.com ',
    'phone' => '1-800-567-1234',
    'zip' => '1234',
]);

$user->email; // johndoe@gmail.com
$user->phone; // 8005671234
$user->zip;   // 01234
```

## Validation Rules

Validation rules are included for each sanitizer.

```php
use Actengage\Sanitize\Rules\Email;
use Actengage\Sanitize\Rules\Phone;
use Actengage\Sanitize\Rules\Zip;

$request->validate([
    'email' => ['required', new Email],
    'phone' => ['required', new Phone],
    'zip' => ['required', new Zip],
]);
```

## Middleware

The `SanitizeInputs` middleware automatically sanitizes matching request fields.

```php
use Actengage\Sanitize\Http\Middleware\SanitizeInputs;

Route::middleware(SanitizeInputs::class)->group(function () {
    // Request inputs for email, phone, and zip are sanitized automatically
});
```

## Custom Sanitizer Macros

You can add additional sanitizer functions using macros.

```php
use Actengage\Sanitize\Facades\Sanitize;

Sanitize::macro('number', function (?string $value) {
    return is_numeric($value) ? $value : null;
});

Sanitize::number('123'); // "123"
Sanitize::number('abc'); // null
```

## Publishing a New Release

This package uses [changesets](https://github.com/changesets/changesets) for automated versioning and releases.

1. Create a branch and make your changes
2. Add a changeset describing the change:
   ```
   pnpm changeset
   ```
   Select the bump level (patch, minor, or major) and write a summary. See the [changeset skill](.claude/skills/changeset.md) for semver rules specific to this package.
3. Open a PR — CI runs Pint, PHPStan, Rector, and Pest
4. Merge the PR — the release workflow creates a "Version Packages" PR that bumps the version in `package.json` and updates `CHANGELOG.md`
5. Review and merge the "Version Packages" PR — a git tag and GitHub Release are created automatically
