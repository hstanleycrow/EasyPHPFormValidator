<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\AfterOrEqualDateRule;
use PHPUnit\Framework\TestCase;

class AfterOrEqualDateRuleTest extends TestCase
{
    public function testPassesWithEqualDate(): void
    {
        $rule = new AfterOrEqualDateRule('2020-01-01');

        $this->assertTrue($rule->passes('2020-01-01'));
    }

    public function testFailsWithEarlierOrMalformedDate(): void
    {
        $rule = new AfterOrEqualDateRule('2020-01-01');

        $this->assertFalse($rule->passes('2019-12-31'));
        $this->assertFalse($rule->passes('not-a-date'));
    }
}
