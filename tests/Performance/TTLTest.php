<?php declare(strict_types=1);

use STDW\Support\TTL;
use Tests\Support\Benchmark;

it('keeps ttl conversion fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => TTL::days(7), 20000);

    expect($ops)->toBeGreaterThan(1000000);
});
