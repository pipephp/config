# Changelog

All notable changes to `pipe/config`.

## Unreleased (planned 0.2.0)

### Breaking
- Dot paths are nested to any depth: `set('a.b.c', v)` stores `['a' => ['b' => ['c' => v]]]` (it used to store the key `'b.c'` under `a`), and `get('app.db.host')` reads nested arrays.
- `Config::$db` is private; use `all()` and `clear()`.
- `config($key, $value)` returns the stored value; `config('k', null)` now stores `null`.

### Added
- `Config::load(string $directory)` and `Config::loadFile(string $file, ?string $key)` for PHP files returning arrays, with clear errors for missing files and non-array returns.
- `get()` accepts a `$default`; `has()`, `all()`, `clear()`.

### Maintenance
- Requires PHP 8.2 or newer (`require.php` is now declared). Tested on PHP 8.2, 8.3, 8.4 and 8.5.
- Tests run on Pest 3 / PHPUnit 11 and fail on warnings, notices and deprecations; GitHub Actions CI added.
- README documents the full public API.
