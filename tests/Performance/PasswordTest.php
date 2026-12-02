<?php declare(strict_types=1);

use STDW\Support\Password;
use Tests\Support\Benchmark;

it('keeps password strength checks fast', function () {
    $ops = Benchmark::opsPerSecond(fn () => Password::strength('MyP4ss!word'), 5000);

    expect($ops)->toBeGreaterThan(10000);
});

it('keeps password hashing and verification usable', function () {
    $hash = Password::hash('benchmark_password', PASSWORD_BCRYPT, 4);

    $hashOps = Benchmark::opsPerSecond(
        fn () => Password::hash('benchmark_password', PASSWORD_BCRYPT, 4),
        10
    );
    $verifyOps = Benchmark::opsPerSecond(
        fn () => Password::verify('benchmark_password', $hash),
        20
    );

    expect($hashOps)->toBeGreaterThan(10)
        ->and($verifyOps)->toBeGreaterThan(10);
});
