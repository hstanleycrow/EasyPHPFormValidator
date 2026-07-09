<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\GreaterThanZeroRule;
use PHPUnit\Framework\TestCase;

class GreaterThanZeroRuleTest extends TestCase
{
    public function testPassesWithPositiveNumber(): void
    {
        $rule = new GreaterThanZeroRule();

        $this->assertTrue($rule->passes(5));
    }

    public function testFailsWithZeroNegativeOrNonNumeric(): void
    {
        $rule = new GreaterThanZeroRule();

        $this->assertFalse($rule->passes(0));
        $this->assertFalse($rule->passes(-1));
        $this->assertFalse($rule->passes('abc'));
    }
}
