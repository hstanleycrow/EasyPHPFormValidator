<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\DecimalPlacesRule;
use PHPUnit\Framework\TestCase;

class DecimalPlacesRuleTest extends TestCase
{
    public function testPassesWithExactDecimalPlaces(): void
    {
        $rule = new DecimalPlacesRule('2');

        $this->assertTrue($rule->passes(12.12));
        $this->assertTrue($rule->passes('12.12'));
    }

    public function testFailsWithWrongDecimalPlacesOrNonNumeric(): void
    {
        $rule = new DecimalPlacesRule('2');

        $this->assertFalse($rule->passes('12.1'));
        $this->assertFalse($rule->passes('abc'));
    }
}
