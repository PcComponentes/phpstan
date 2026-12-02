<?php
declare(strict_types=1);

namespace PcComponentes\PHPStan\Tests\Fixtures;

use Assert\Assert;

/**
 * @param list<mixed> $values
 * @return list<string>
 */
function assertAll(array $values): array
{
    Assert::that($values)->all()->string();

    return $values;
}

function verifyLazy(mixed $value): string
{
    Assert::lazy()->that($value)->string()->verifyNow();

    return $value;
}
