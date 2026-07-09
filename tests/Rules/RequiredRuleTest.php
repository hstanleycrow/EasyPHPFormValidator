<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\RequiredRule;
use PHPUnit\Framework\TestCase;

class RequiredRuleTest extends TestCase
{
    public function testPassesWithNonEmptyValue(): void
    {
        $rule = new RequiredRule();

        $this->assertTrue($rule->passes('Harold'));
    }

    public function testFailsWithEmptyStringOrNull(): void
    {
        $rule = new RequiredRule();

        $this->assertFalse($rule->passes(''));
        $this->assertFalse($rule->passes(null));
    }

    public function testMessageContainsAttributeName(): void
    {
        $rule = new RequiredRule();

        $this->assertSame('name is required.', $rule->message('name'));
    }
}
