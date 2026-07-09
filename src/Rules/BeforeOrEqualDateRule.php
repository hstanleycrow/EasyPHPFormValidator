<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

use DateTime;
use Exception;

class BeforeOrEqualDateRule implements RuleInterface
{
    protected string $dateToCompare;

    public function __construct(string $dateToCompare)
    {
        $this->dateToCompare = $dateToCompare;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_string($value)) {
            return false;
        }

        try {
            return new DateTime($value) <= new DateTime($this->dateToCompare);
        } catch (Exception) {
            return false;
        }
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a date before or equal to {$this->dateToCompare}.";
    }
}
