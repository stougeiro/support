<?php declare(strict_types=1);

use STDW\Support\Base64;
use Tests\Support\Benchmark;

it('keeps base64 encoding fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Base64::encode('benchmark payload'), 20000);

    expect($ops)->toBeGreaterThan(100000);
});

it('keeps base64 decoding fast', function () {
    $encoded = Base64::encode('benchmark payload');

    $ops = Benchmark::opsPerSecond(fn () => Base64::decode($encoded), 20000);

    expect($ops)->toBeGreaterThan(100000);
});
