<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class GreaterThanZeroRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_numeric($value) && $value > 0;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be greater than zero.";
    }
}
