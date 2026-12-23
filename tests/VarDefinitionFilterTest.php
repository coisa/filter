<?php

namespace CoiSA\Filter;

use ArrayIterator;
use PHPUnit\Framework\TestCase;

final class VarDefinitionFilterTest extends TestCase
{
    public function testArraysAndIteratorsKeepTheSameKeys(): void
    {
        $filter = new VarDefinitionFilter(['count' => FILTER_VALIDATE_INT]);
        $input = ['count' => '42', 'ignored' => 'x'];
        $generator = static function () use ($input) {
            yield from $input;
        };

        foreach ([$input, new ArrayIterator($input), $generator()] as $data) {
            self::assertSame(['count' => 42], $filter->filter($data));
        }

        self::assertSame(['count' => null], $filter->filter([]));
    }
}
