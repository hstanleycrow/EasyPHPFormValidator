<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\MaxRule;
use PHPUnit\Framework\TestCase;

class MaxRuleTest extends TestCase
{
    public function testPassesWithStringLengthAndNumericValueAtOrBelowMax(): void
    {
        $rule = new MaxRule('10');

        $this->assertTrue($rule->passes('Harold'));
        $this->assertTrue($rule->passes(5));
    }

    public function testFailsWithValueAboveMaxOrUnsupportedType(): void
    {
        $rule = new MaxRule('3');

        $this->assertFalse($rule->passes('too long'));
        $this->assertFalse($rule->passes(null));
    }

    public function testNumericStringsAreMeasuredByLengthNotByValue(): void
    {
        $rule = new MaxRule('3');

        $this->assertTrue($rule->passes('123'));
        // "1234" is a 4-character string -> length 4 > 3 -> fails.
        $this->assertFalse($rule->passes('1234'));
        // A long numeric string is judged by length, not its huge value.
        $this->assertFalse($rule->passes('99999'));
    }

    public function testRealNumericValuesAreMeasuredByValue(): void
    {
        $rule = new MaxRule('100');

        $this->assertTrue($rule->passes(50));
        $this->assertFalse($rule->passes(150));
        $this->assertTrue($rule->passes(99.9));
    }
}
