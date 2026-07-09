<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests;

use hstanleycrow\EasyPHPFormValidator\Rules\RuleInterface;
use hstanleycrow\EasyPHPFormValidator\ValidationException;
use hstanleycrow\EasyPHPFormValidator\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function testValidateDoesNotThrowWhenAllRulesPass(): void
    {
        $this->expectNotToPerformAssertions();

        Validator::validate(
            ['name' => 'Harold', 'age' => '46'],
            ['name' => 'required|string|min:3|max:10', 'age' => 'required|integer']
        );
    }

    public function testValidateThrowsWithFieldErrorsWhenARuleFails(): void
    {
        try {
            Validator::validate(['name' => ''], ['name' => 'required']);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('name', $e->getErrors());
            $this->assertSame('name is required.', $e->getErrors()['name'][0]);
        }
    }

    public function testValidateUsesCustomMessageWhenProvided(): void
    {
        try {
            Validator::validate(
                ['name' => ''],
                ['name' => 'required'],
                ['name.required' => 'El Nombre es obligatorio']
            );
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertSame('El Nombre es obligatorio', $e->getErrors()['name'][0]);
        }
    }

    public function testValidatePassesTheFullDataArrayToRulesForCrossFieldChecks(): void
    {
        $this->expectNotToPerformAssertions();

        Validator::validate(
            ['password' => 'secret', 'password_confirmation' => 'secret'],
            ['password' => 'confirmed:password']
        );
    }

    public function testExtendRegistersACustomRuleWithoutModifyingTheCore(): void
    {
        Validator::extend('evenNumber', EvenNumberRule::class);

        try {
            Validator::validate(['n' => 3], ['n' => 'evenNumber']);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertSame('n must be even.', $e->getErrors()['n'][0]);
        }
    }
}

class EvenNumberRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_numeric($value) && ((int) $value) % 2 === 0;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be even.";
    }
}
