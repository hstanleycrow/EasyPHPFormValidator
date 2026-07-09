<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class PhoneNumberRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $value = str_replace([' ', '-'], '', $value);

        return preg_match('/^\+?[0-9]{6,15}$/', $value) === 1;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a valid phone number.";
    }
}
