<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class InRule implements RuleInterface
{
    protected array $allowedValues;

    public function __construct(string $allowedValues)
    {
        $this->allowedValues = explode(',', $allowedValues);
    }

    public function passes(mixed $value, array $data = []): bool
    {
        return in_array($value, $this->allowedValues);
    }

    public function message(string $attribute): string
    {
        $allowedValuesStr = implode(', ', $this->allowedValues);
        return "$attribute must be one of the following values: $allowedValuesStr.";
    }
}
