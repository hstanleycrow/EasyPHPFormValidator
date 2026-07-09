<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\AfterDateRule;
use PHPUnit\Framework\TestCase;

class AfterDateRuleTest extends TestCase
{
    public function testPassesWithLaterDate(): void
    {
        $rule = new AfterDateRule('2020-01-01');

        $this->assertTrue($rule->passes('2020-01-02'));
    }

    public function testFailsWithEarlierOrMalformedDate(): void
    {
        $rule = new AfterDateRule('2020-01-01');

        $this->assertFalse($rule->passes('2019-12-31'));
        $this->assertFalse($rule->passes('not-a-date'));
    }
}
