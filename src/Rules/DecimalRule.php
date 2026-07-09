<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class DecimalRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_numeric($value) && floor((float) $value) != $value;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a decimal number.";
    }
}
