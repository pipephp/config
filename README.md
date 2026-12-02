<h1 align=center>🔥 Pipe Config is Simple</h1>

<p align=center>
  <samp>Simple, pure PHP configuration store</samp>
</p>

<p align="center">
    <a href="https://packagist.org/packages/pipe/config"><img src="https://poser.pugx.org/pipe/config/v/stable?style=for-the-badge" alt="Latest Stable Version"/></a>
    <a href="https://packagist.org/packages/pipe/config"><img src="https://poser.pugx.org/pipe/config/downloads?style=for-the-badge" alt="Total Downloads"/></a>
    <a href="https://packagist.org/packages/pipe/config"><img src="https://poser.pugx.org/pipe/config/license?style=for-the-badge" alt="License"/></a>
</p>

---

## Installation

```bash
composer require pipe/config
```

Requires PHP 8.2 or newer. No runtime dependencies.

## Usage

Configuration files are plain PHP files that return arrays:

```php
// config/app.php
return [
    'name' => 'My Application',
    'db' => ['host' => 'localhost', 'port' => 3306],
];
```

```php
use Pipe\Config;
use function Pipe\config;

Config::load(__DIR__ . '/config');           // app.php is stored under "app", session.php under "session", ...

Config::get('app.name');                     // "My Application"
Config::get('app.db.port');                  // 3306
Config::get('app.missing', 'fallback');      // "fallback"

config('app.debug', true);                   // set a value
config('app.debug');                         // read it back
```

## API

All methods are static. They can also be called on an instance, as `$config->get('app.name')`.

| Method | Description |
|---|---|
| `Config::get(string $path, mixed $default = null): mixed` | The value at a dot path of any depth, or `$default` when any part is missing. |
| `Config::set(string $path, mixed $value): void` | Sets a value. Nested arrays are created as needed, and a scalar in the way is replaced by an array. |
| `Config::has(string $path): bool` | Whether the path exists, including when its value is `null`. |
| `Config::all(): array` / `Config::clear(): void` | Every value / remove every value. |
| `Config::load(string $directory): void` | Loads every `*.php` file in the directory, alphabetically and not recursively. Each file is stored under its base name. Throws `InvalidArgumentException` when the directory doesn't exist. |
| `Config::loadFile(string $file, ?string $key = null): void` | Loads one file, by default under its base name. Throws `InvalidArgumentException` when the file is missing, and `UnexpectedValueException` when it doesn't return an array. |
| `Pipe\config(string $key, mixed $val = null): mixed` | With one argument, reads a value. With two, sets it and returns it; `config('k', null)` stores `null`. |

Values are stored in one process-wide static array.

## Testing

```bash
composer install
composer test
```


## Philosophy

1. **Small is Beautiful.**
   - Do one thing,
   - Do one thing well.
1. **Get the PoC out ASAP.**
   - Consider your code dead two weeks after inception.
1. **n'joy!**

<small>_sounds familiar?_ [It should!](https://en.wikipedia.org/wiki/Unix_philosophy#Origin)</small>
