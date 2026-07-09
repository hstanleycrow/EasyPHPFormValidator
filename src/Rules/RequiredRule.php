<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class RequiredRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return isset($value) && $value !== '';
    }

    public function message(string $attribute): string
    {
        return "$attribute is required.";
    }
}
