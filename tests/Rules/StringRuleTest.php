<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\StringRule;
use PHPUnit\Framework\TestCase;

class StringRuleTest extends TestCase
{
    public function testPassesWithString(): void
    {
        $rule = new StringRule();

        $this->assertTrue($rule->passes('hello'));
    }

    public function testFailsWithNonString(): void
    {
        $rule = new StringRule();

        $this->assertFalse($rule->passes(123));
        $this->assertFalse($rule->passes(null));
    }
}
