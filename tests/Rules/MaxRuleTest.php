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

    public function testComparesNumericStringsByValueNotByLength(): void
    {
        $rule = new MaxRule('50');

        $this->assertTrue($rule->passes('46'));
        $this->assertFalse($rule->passes('99'));
    }
}
