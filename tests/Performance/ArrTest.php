<?php declare(strict_types=1);

use STDW\Support\Arr;
use Tests\Support\Benchmark;

it('keeps simple array operations fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Arr::wrap('value'), 20000);

    expect($ops)->toBeGreaterThan(100000);
});

it('keeps nested array conversion fast', function () {
    $array = ['a' => ['b' => ['c' => 1]], 'd' => ['e' => 2]];

    $ops = Benchmark::opsPerSecond(fn () => Arr::dot($array), 10000);

    expect($ops)->toBeGreaterThan(10000);
});
