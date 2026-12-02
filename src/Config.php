<?php

declare(strict_types=1);

namespace Pipe;

use InvalidArgumentException;
use UnexpectedValueException;

/**
 * Process-wide configuration store with dot-path access.
 *
 *     Config::load(__DIR__ . '/config');   // config/app.php -> "app"
 *     Config::get('app.db.host', 'localhost');
 *
 * All methods are static; they can also be called on an instance ($config->get('app.name')).
 */
class Config
{
    /** @var array<string, mixed> */
    private static array $db = [];

    /** Set a value; "a.b.c" creates or overwrites nested arrays as needed. */
    public static function set(string $path, mixed $value): void
    {
        $node = &self::$db;
        foreach (explode('.', $path) as $key) {
            if (!is_array($node)) {
                $node = [];
            }
            $node = &$node[$key];
        }
        $node = $value;
    }

    /** Value at a dot path, or $default when any part of the path is missing. */
    public static function get(string $path, mixed $default = null): mixed
    {
        $node = self::$db;
        foreach (explode('.', $path) as $key) {
            if (!is_array($node) || !array_key_exists($key, $node)) {
                return $default;
            }
            $node = $node[$key];
        }

        return $node;
    }

    /** True when the dot path exists (even if its value is null). */
    public static function has(string $path): bool
    {
        $missing = new \stdClass();

        return self::get($path, $missing) !== $missing;
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return self::$db;
    }

    /** Remove every value. */
    public static function clear(): void
    {
        self::$db = [];
    }

    /**
     * Load every *.php file in $directory (not recursive, alphabetical order).
     * Each file must return an array, stored under its base name: app.php -> "app".
     *
     * @throws InvalidArgumentException when the directory does not exist
     * @throws UnexpectedValueException when a file does not return an array
     */
    public static function load(string $directory): void
    {
        if (!is_dir($directory)) {
            throw new InvalidArgumentException("Config directory $directory does not exist.");
        }

        $files = glob(rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . '*.php') ?: [];
        sort($files);
        foreach ($files as $file) {
            self::loadFile($file);
        }
    }

    /**
     * Load one PHP file that returns an array, stored under $key (default: the file's base name).
     *
     * @throws InvalidArgumentException when the file does not exist
     * @throws UnexpectedValueException when the file does not return an array
     */
    public static function loadFile(string $file, ?string $key = null): void
    {
        if (!is_file($file)) {
            throw new InvalidArgumentException("Config file $file does not exist.");
        }

        $data = (static fn () => require func_get_arg(0))($file);
        if (!is_array($data)) {
            throw new UnexpectedValueException("Config file $file must return an array, " . get_debug_type($data) . ' returned.');
        }

        self::set($key ?? basename($file, '.php'), $data);
    }
}
