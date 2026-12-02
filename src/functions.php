<?php

declare(strict_types=1);

namespace Pipe;

/**
 * config('app.name')        reads a value (null when missing)
 * config('app.name', 'X')   sets a value and returns it; config('k', null) stores null
 */
function config(string $key, mixed $val = null): mixed
{
    if (func_num_args() > 1) {
        Config::set($key, $val);

        return $val;
    }

    return Config::get($key);
}
