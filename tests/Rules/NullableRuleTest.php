<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\NullableRule;
use PHPUnit\Framework\TestCase;

class NullableRuleTest extends TestCase
{
    public function testPassesWithNull(): void
    {
        $rule = new NullableRule();

        $this->assertTrue($rule->passes(null));
    }

    public function testPassesWithAnyValue(): void
    {
        $rule = new NullableRule();

        $this->assertTrue($rule->passes('anything'));
    }
}
