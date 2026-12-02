<?php declare(strict_types=1);

use STDW\Support\Str;
use Tests\Support\Benchmark;

it('keeps string normalization fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Str::ttrim('  hello   world  '), 20000);

    expect($ops)->toBeGreaterThan(100000);
});

it('keeps slug generation and masking fast', function () {
    $slugOps = Benchmark::opsPerSecond(fn () => Str::slugify('Olá Mundo'), 2000);
    $maskOps = Benchmark::opsPerSecond(fn () => Str::mask('###.###.###-##', '12345678901'), 10000);

    expect($slugOps)->toBeGreaterThan(1000)
        ->and($maskOps)->toBeGreaterThan(10000);
});
