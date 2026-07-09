<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\DecimalRule;
use PHPUnit\Framework\TestCase;

class DecimalRuleTest extends TestCase
{
    public function testPassesWithDecimalNumber(): void
    {
        $rule = new DecimalRule();

        $this->assertTrue($rule->passes(12.5));
    }

    public function testFailsWithWholeNumberOrNonNumeric(): void
    {
        $rule = new DecimalRule();

        $this->assertFalse($rule->passes(12));
        $this->assertFalse($rule->passes('abc'));
    }
}
