<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class DecimalPlacesRule implements RuleInterface
{
    protected int $decimals;

    public function __construct(string $decimals)
    {
        $this->decimals = (int) $decimals;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        return preg_match('/^\d+(\.\d{' . $this->decimals . '})?$/', (string) $value) === 1;
    }

    public function message(string $attribute): string
    {
        return "$attribute must have exactly $this->decimals decimal places.";
    }
}
