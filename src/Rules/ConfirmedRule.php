<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class ConfirmedRule implements RuleInterface
{
    protected string $confirmationField;

    public function __construct(string $fieldToConfirm)
    {
        $this->confirmationField = $fieldToConfirm . '_confirmation';
    }

    public function passes(mixed $value, array $data = []): bool
    {
        return $value === ($data[$this->confirmationField] ?? null);
    }

    public function message(string $attribute): string
    {
        $confirmationAttribute = str_replace('_confirmation', '', $this->confirmationField);
        return "$attribute must match $confirmationAttribute.";
    }
}
