<?php
declare(strict_types=1);

namespace PcComponentes\PHPStan\Tests;

use PHPUnit\Framework\TestCase;

final class AssertTypeInferenceTest extends TestCase
{
    public function testInfersTypesFromAssertChains(): void
    {
        $root = \dirname(__DIR__);
        $process = \proc_open(
            [
                \PHP_BINARY,
                $root . '/vendor/bin/phpstan',
                'analyse',
                '--configuration=' . $root . '/phpstan.neon',
                '--level=8',
                '--no-progress',
                __DIR__ . '/fixtures/assertions.php',
            ],
            [1 => ['pipe', 'w'], 2 => ['redirect', 1]],
            $pipes,
            $root,
        );

        self::assertIsResource($process);

        $output = \stream_get_contents($pipes[1]);
        \fclose($pipes[1]);

        self::assertSame(0, \proc_close($process), (string) $output);
    }
}
