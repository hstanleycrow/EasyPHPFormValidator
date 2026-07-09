<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class EmailRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a valid email address.";
    }
}
