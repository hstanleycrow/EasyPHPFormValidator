<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Tests\Rules;

use hstanleycrow\EasyPHPFormValidator\Rules\UrlRule;
use PHPUnit\Framework\TestCase;

class UrlRuleTest extends TestCase
{
    public function testPassesWithValidHttpUrl(): void
    {
        $rule = new UrlRule();

        $this->assertTrue($rule->passes('https://harold.com/blog.mama'));
    }

    public function testPassesWithBareDomainAndNoPath(): void
    {
        $rule = new UrlRule();

        $this->assertTrue($rule->passes('https://example.com'));
    }

    public function testFailsWithInvalidSchemeOrNonString(): void
    {
        $rule = new UrlRule();

        $this->assertFalse($rule->passes('ftp://example.com'));
        $this->assertFalse($rule->passes('not a url'));
        $this->assertFalse($rule->passes(null));
    }
}
