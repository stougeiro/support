<?php declare(strict_types=1);

use STDW\Support\Date;
use Tests\Support\Benchmark;

it('keeps date validation fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Date::isValidDate('2024-12-31'), 20000);

    expect($ops)->toBeGreaterThan(100000);
});

it('keeps date diffing reasonably fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Date::diff('2024-01-01', '2024-12-31'), 2000);

    expect($ops)->toBeGreaterThan(1000);
});
