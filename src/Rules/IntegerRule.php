<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class IntegerRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_int($value) || (is_string($value) && filter_var($value, FILTER_VALIDATE_INT) !== false);
    }

    public function message(string $attribute): string
    {
        return "$attribute must be an integer.";
    }
}
