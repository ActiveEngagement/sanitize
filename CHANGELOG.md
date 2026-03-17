# Changelog

## 3.0.0

### Major Changes

- [#1](https://github.com/ActiveEngagement/sanitize/pull/1) [`76d111a`](https://github.com/ActiveEngagement/sanitize/commit/76d111ac1b47af47d330a307acf1110bf1c26154) Thanks [@actengage](https://github.com/actengage)! - ### Added Laravel 13 support

  Extended the `laravel/framework` constraint to `^11.0|^12.0|^13.0`.

  ### Modernized dev tooling

  - Replaced PHPUnit with **Pest PHP** for all tests
  - Added **Laravel Pint** for code style enforcement
  - Added **PHPStan** (level 10) with Larastan for static analysis
  - Added **Rector** for automated refactoring (PHP 8.2 sets, dead code, code quality, type declarations)
  - Added **Changesets** for automated versioning and releases
  - Added **Laravel Boost** for AI-assisted development

  ### Fixed PHPStan level 10 compliance

  - Added generic type parameters to all cast classes (`CastsAttributes<string|null, string|null>`)
  - Added proper type signatures to cast `get()`/`set()` methods
  - Added null guards in sanitizers to avoid passing `null` to string functions
  - Added `is_string()` guards in validation rules before passing `mixed` values to sanitizers
  - Added typed `Closure` annotation on middleware `handle()` method
  - Added return types to `ServiceProvider` and `Facades\Sanitize`

  ### Improved code quality via Rector

  - Converted `substr($value, 0, 1) === '0'` to `str_starts_with($value, '0')` in Phone sanitizer
  - Simplified unnecessary variable assignment in Email sanitizer
  - Added `(): void` return types to all Pest test closures
  - Converted single-expression closures to arrow functions

  ### Updated README

  - Added documentation for validation rules, middleware, and custom macros
  - Added release workflow instructions using changesets
  - Fixed incorrect examples (invalid email domain, 555 phone numbers rejected by sanitizer)
  - Removed outdated config publishing section
