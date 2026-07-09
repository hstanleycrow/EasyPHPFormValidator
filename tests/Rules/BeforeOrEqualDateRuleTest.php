<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\BeforeOrEqualDateRule;
use PHPUnit\Framework\TestCase;

class BeforeOrEqualDateRuleTest extends TestCase
{
    public function testPassesWithEqualDate(): void
    {
        $rule = new BeforeOrEqualDateRule('2020-01-01');

        $this->assertTrue($rule->passes('2020-01-01'));
    }

    public function testFailsWithLaterOrMalformedDate(): void
    {
        $rule = new BeforeOrEqualDateRule('2020-01-01');

        $this->assertFalse($rule->passes('2020-01-02'));
        $this->assertFalse($rule->passes('not-a-date'));
    }
}
