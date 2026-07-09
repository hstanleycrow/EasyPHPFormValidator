<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\DateRule;
use PHPUnit\Framework\TestCase;

class DateRuleTest extends TestCase
{
    public function testPassesWithValidDateInDefaultFormat(): void
    {
        $rule = new DateRule();

        $this->assertTrue($rule->passes('2026-07-09'));
    }

    public function testFailsWithMalformedDateOrNonString(): void
    {
        $rule = new DateRule();

        $this->assertFalse($rule->passes('not-a-date'));
        $this->assertFalse($rule->passes(null));
    }

    public function testRespectsCustomFormat(): void
    {
        $rule = new DateRule('d/m/Y');

        $this->assertTrue($rule->passes('09/07/2026'));
        $this->assertFalse($rule->passes('2026-07-09'));
    }
}
