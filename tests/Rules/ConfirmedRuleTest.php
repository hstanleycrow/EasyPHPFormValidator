<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\ConfirmedRule;
use PHPUnit\Framework\TestCase;

class ConfirmedRuleTest extends TestCase
{
    public function testPassesWhenDataArrayHasMatchingConfirmationField(): void
    {
        $rule = new ConfirmedRule('password');

        $this->assertTrue($rule->passes('secret', ['password_confirmation' => 'secret']));
    }

    public function testFailsWhenConfirmationFieldMissingOrMismatched(): void
    {
        $rule = new ConfirmedRule('password');

        $this->assertFalse($rule->passes('secret', ['password_confirmation' => 'other']));
        $this->assertFalse($rule->passes('secret', []));
    }

    public function testCanBeInstantiatedWithoutAFieldAndFailsSafely(): void
    {
        $rule = new ConfirmedRule();

        $this->assertFalse($rule->passes('secret', ['password_confirmation' => 'secret']));
        $this->assertSame('password must match password.', $rule->message('password'));
    }
}
