<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests;

use hstanleycrow\EasyPHPFormValidator\ValidationException;
use PHPUnit\Framework\TestCase;

class ValidationExceptionTest extends TestCase
{
    public function testGetErrorsReturnsTheErrorsPassedToTheConstructor(): void
    {
        $errors = ['name' => ['name is required.']];
        $exception = new ValidationException($errors);

        $this->assertSame($errors, $exception->getErrors());
    }

    public function testDefaultMessageIsUsedWhenNoneProvided(): void
    {
        $exception = new ValidationException(['name' => ['name is required.']]);

        $this->assertSame('Validation failed', $exception->getMessage());
    }
}
