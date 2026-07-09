<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\InRule;
use PHPUnit\Framework\TestCase;

class InRuleTest extends TestCase
{
    public function testPassesWithAllowedValue(): void
    {
        $rule = new InRule('apple,banana,orange');

        $this->assertTrue($rule->passes('apple'));
    }

    public function testFailsWithValueNotInList(): void
    {
        $rule = new InRule('apple,banana,orange');

        $this->assertFalse($rule->passes('kiwi'));
    }

    public function testMessageListsAllowedValues(): void
    {
        $rule = new InRule('apple,banana,orange');

        $this->assertSame(
            'fruit must be one of the following values: apple, banana, orange.',
            $rule->message('fruit')
        );
    }
}
