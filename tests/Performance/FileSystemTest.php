<?php declare(strict_types=1);

use STDW\Support\FileSystem;
use Tests\Support\Benchmark;

it('keeps path and size formatting fast', function () {
    $pathOps = Benchmark::opsPerSecond(fn () => FileSystem::absolute('app/src/../src/File.php'), 20000);
    $unitOps = Benchmark::opsPerSecond(fn () => FileSystem::unit(1048576), 20000);

    expect($pathOps)->toBeGreaterThan(100000)
        ->and($unitOps)->toBeGreaterThan(100000);
});

it('keeps single-file size inspection fast', function () {
    $file = sys_get_temp_dir() . '/support_perf_size_' . uniqid();
    file_put_contents($file, str_repeat('x', 1024));

    $ops = Benchmark::opsPerSecond(fn () => FileSystem::size($file), 1000);

    expect($ops)->toBeGreaterThan(1000);

    unlink($file);
});
