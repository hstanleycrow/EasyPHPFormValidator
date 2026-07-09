<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\BeforeDateRule;
use PHPUnit\Framework\TestCase;

class BeforeDateRuleTest extends TestCase
{
    public function testPassesWithEarlierDate(): void
    {
        $rule = new BeforeDateRule('2020-01-02');

        $this->assertTrue($rule->passes('2020-01-01'));
    }

    public function testFailsWithLaterOrMalformedDate(): void
    {
        $rule = new BeforeDateRule('2020-01-01');

        $this->assertFalse($rule->passes('2020-01-02'));
        $this->assertFalse($rule->passes('not-a-date'));
    }
}
