<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules\CustomRules;

use hstanleycrow\EasyPHPFormValidator\Rules\RuleInterface;

class SvPhoneNumberRule implements RuleInterface
{
    protected string $type;

    public function __construct(string $type)
    {
        $this->type = $type;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $value = str_replace([' ', '-'], '', $value);

        if (strlen($value) !== 8) {
            return false;
        }

        $firstDigit = substr($value, 0, 1);
        if ($this->type === 'fix') {
            return $firstDigit === '2';
        }

        if ($this->type === 'mov') {
            return in_array($firstDigit, ['6', '7', '8']);
        }

        return false;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a valid phone number.";
    }
}
