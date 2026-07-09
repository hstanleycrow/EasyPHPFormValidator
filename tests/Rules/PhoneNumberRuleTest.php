<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\PhoneNumberRule;
use PHPUnit\Framework\TestCase;

class PhoneNumberRuleTest extends TestCase
{
    public function testPassesWithValidPhoneNumber(): void
    {
        $rule = new PhoneNumberRule();

        $this->assertTrue($rule->passes('+1 555-123-4567'));
    }

    public function testFailsWithTooShortNumberOrNonString(): void
    {
        $rule = new PhoneNumberRule();

        $this->assertFalse($rule->passes('123'));
        $this->assertFalse($rule->passes(null));
    }
}
