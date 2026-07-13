<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\MinRule;
use PHPUnit\Framework\TestCase;

class MinRuleTest extends TestCase
{
    public function testPassesWithStringLengthAndNumericValueAtOrAboveMin(): void
    {
        $rule = new MinRule('3');

        $this->assertTrue($rule->passes('abc'));
        $this->assertTrue($rule->passes(5));
    }

    public function testFailsWithValueBelowMinOrUnsupportedType(): void
    {
        $rule = new MinRule('3');

        $this->assertFalse($rule->passes('ab'));
        $this->assertFalse($rule->passes(null));
    }

    public function testNumericStringsAreMeasuredByLengthNotByValue(): void
    {
        $rule = new MinRule('3');

        // "12" is a 2-character string -> length 2 < 3 -> fails,
        // even though its numeric value (12) is above the min.
        $this->assertFalse($rule->passes('12'));
        $this->assertTrue($rule->passes('123'));
    }

    public function testRealNumericValuesAreMeasuredByValue(): void
    {
        $rule = new MinRule('6');

        $this->assertFalse($rule->passes(5));
        $this->assertTrue($rule->passes(6));
        $this->assertTrue($rule->passes(7.5));
    }
}
