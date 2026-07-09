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

    public function testComparesNumericStringsByValueNotByLength(): void
    {
        $rule = new MinRule('18');

        $this->assertTrue($rule->passes('46'));
        $this->assertFalse($rule->passes('5'));
    }
}
