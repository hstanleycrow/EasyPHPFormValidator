<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\IntegerRule;
use PHPUnit\Framework\TestCase;

class IntegerRuleTest extends TestCase
{
    public function testPassesWithNativeIntAndNumericString(): void
    {
        $rule = new IntegerRule();

        $this->assertTrue($rule->passes(46));
        $this->assertTrue($rule->passes('46'));
    }

    public function testFailsWithNonIntegerValue(): void
    {
        $rule = new IntegerRule();

        $this->assertFalse($rule->passes('abc'));
        $this->assertFalse($rule->passes('3.5'));
    }
}
