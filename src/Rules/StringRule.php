<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class StringRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_string($value);
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a string.";
    }
}
