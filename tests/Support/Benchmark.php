<?php declare(strict_types=1);

namespace Tests\Support;

final class Benchmark
{
    public static function opsPerSecond(callable $callback, int $iterations = 1000): float
    {
        for ($i = 0; $i < 10; $i++) {
            $callback();
        }

        $start = hrtime(true);

        for ($i = 0; $i < $iterations; $i++) {
            $callback();
        }

        $elapsed = (hrtime(true) - $start) / 1e9;

        return $iterations / max($elapsed, 1e-9);
    }
}
