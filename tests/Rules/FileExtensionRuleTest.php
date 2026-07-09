<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\FileExtensionRule;
use PHPUnit\Framework\TestCase;

class FileExtensionRuleTest extends TestCase
{
    public function testPassesWithAllowedExtension(): void
    {
        $rule = new FileExtensionRule('jpg,png,pdf');

        $this->assertTrue($rule->passes('photo.jpg'));
    }

    public function testFailsWithDisallowedExtensionOrEmptyValue(): void
    {
        $rule = new FileExtensionRule('jpg,png,pdf');

        $this->assertFalse($rule->passes('document.txt'));
        $this->assertFalse($rule->passes(''));
        $this->assertFalse($rule->passes(null));
    }
}
