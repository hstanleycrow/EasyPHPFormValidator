<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class MinRule implements RuleInterface
{
    protected float $min;

    public function __construct(string $min)
    {
        $this->min = (float) $min;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        // Strings are measured by length (form input always arrives as string);
        // real numeric values (int/float) are compared by value.
        if (is_string($value)) {
            return strlen($value) >= $this->min;
        }

        if (is_numeric($value)) {
            return $value >= $this->min;
        }

        return false;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be at least $this->min characters or value";
    }
}
