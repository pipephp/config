<?php

use Pipe\Config;

use function Pipe\config;

beforeEach(function () {
    Config::clear();
});

it("sets and gets a value with the function", function () {
    expect(config('key', 'val'))->toBe('val');
    expect(config('key'))->toBe('val');
});

it("stores nested values for dot paths", function () {
    config('key.subkey.one.two', 'val');

    expect(Config::all())->toBe(['key' => ['subkey' => ['one' => ['two' => 'val']]]]);
    expect(config('key.subkey.one.two'))->toBe('val');
    expect(config('key.subkey'))->toBe(['one' => ['two' => 'val']]);
});

it("reads deep paths inside arrays that were set whole", function () {
    Config::set('app', ['name' => 'X', 'db' => ['host' => 'h']]);

    expect(Config::get('app.name'))->toBe('X');
    expect(Config::get('app.db.host'))->toBe('h');
});

it("returns null or the default for missing keys", function () {
    Config::set('app', ['name' => 'X']);

    expect(Config::get('missing'))->toBeNull();
    expect(Config::get('missing.key', 'd'))->toBe('d');
    expect(Config::get('app.name.deeper', 'd'))->toBe('d');
});

it("distinguishes stored null from missing", function () {
    config('nothing', null);

    expect(Config::has('nothing'))->toBeTrue();
    expect(Config::get('nothing', 'd'))->toBeNull();
    expect(Config::has('missing'))->toBeFalse();
});

it("stores arrays as values", function () {
    config('key.list', ['val']);
    expect(config('key.list')[0])->toBe('val');
});

it("overwrites a scalar when a deeper path is set", function () {
    Config::set('a', 'scalar');
    Config::set('a.b', 1);
    expect(Config::get('a'))->toBe(['b' => 1]);
});

it("can be used through an instance", function () {
    Config::set('app.name', 'X');
    $config = new Config();
    expect($config->get('app.name'))->toBe('X');
});

describe("loading files", function () {
    it("loads every PHP file of a directory under its base name", function () {
        Config::load(__DIR__ . '/fixtures/config');

        expect(Config::get('app.name'))->toBe('My Application');
        expect(Config::get('app.db.port'))->toBe(3306);
        expect(Config::get('session.driver'))->toBe('files');
        expect(array_keys(Config::all()))->toBe(['app', 'session']);
    });

    it("loads one file under a custom key", function () {
        Config::loadFile(__DIR__ . '/fixtures/config/app.php', 'settings');
        expect(Config::get('settings.debug'))->toBeFalse();
    });

    it("rejects a missing directory", function () {
        Config::load(__DIR__ . '/fixtures/none');
    })->throws(InvalidArgumentException::class);

    it("rejects a missing file", function () {
        Config::loadFile(__DIR__ . '/fixtures/none.php');
    })->throws(InvalidArgumentException::class);

    it("rejects files that do not return an array", function () {
        Config::load(__DIR__ . '/fixtures/bad');
    })->throws(UnexpectedValueException::class, 'must return an array, string returned');
});
