<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class MaxRule implements RuleInterface
{
    protected float $max;

    public function __construct(string $max)
    {
        $this->max = (float) $max;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (is_numeric($value)) {
            return $value <= $this->max;
        }

        if (is_string($value)) {
            return strlen($value) <= $this->max;
        }

        return false;
    }

    public function message(string $attribute): string
    {
        return "$attribute must not exceed $this->max characters or value";
    }
}
