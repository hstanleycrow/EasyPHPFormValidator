<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules\CustomRules;

use hstanleycrow\EasyPHPFormValidator\Rules\CustomRules\SvPhoneNumberRule;
use PHPUnit\Framework\TestCase;

class SvPhoneNumberRuleTest extends TestCase
{
    public function testPassesWithValidFixedLineNumber(): void
    {
        $rule = new SvPhoneNumberRule('fix');

        $this->assertTrue($rule->passes('2202-5562'));
    }

    public function testFailsWithMobilePrefixWhenTypeIsFixed(): void
    {
        $rule = new SvPhoneNumberRule('fix');

        $this->assertFalse($rule->passes('6202-5562'));
    }

    public function testFailsWithWrongLengthOrNonString(): void
    {
        $rule = new SvPhoneNumberRule('mov');

        $this->assertFalse($rule->passes('123'));
        $this->assertFalse($rule->passes(null));
    }
}
