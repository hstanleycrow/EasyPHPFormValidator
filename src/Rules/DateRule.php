<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class DateRule implements RuleInterface
{
    protected string $format;

    public function __construct(string $format = 'Y-m-d')
    {
        $this->format = $format;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $parsedDate = date_create_from_format($this->format, $value);
        return $parsedDate !== false && date_format($parsedDate, $this->format) === $value;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be a valid date in the format: {$this->format}.";
    }
}
