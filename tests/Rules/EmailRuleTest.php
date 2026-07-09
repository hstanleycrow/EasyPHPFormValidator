<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\EmailRule;
use PHPUnit\Framework\TestCase;

class EmailRuleTest extends TestCase
{
    public function testPassesWithValidEmail(): void
    {
        $rule = new EmailRule();

        $this->assertTrue($rule->passes('jeloumyfriend@gmail.com'));
    }

    public function testFailsWithInvalidEmailOrNonString(): void
    {
        $rule = new EmailRule();

        $this->assertFalse($rule->passes('not-an-email'));
        $this->assertFalse($rule->passes(null));
    }
}
