<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class ConfirmedRule implements RuleInterface
{
    protected ?string $confirmationField;

    public function __construct(?string $fieldToConfirm = null)
    {
        $this->confirmationField = $fieldToConfirm !== null
            ? $fieldToConfirm . '_confirmation'
            : null;
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if ($this->confirmationField === null) {
            return false;
        }

        return $value === ($data[$this->confirmationField] ?? null);
    }

    public function message(string $attribute): string
    {
        $confirmationAttribute = $this->confirmationField !== null
            ? str_replace('_confirmation', '', $this->confirmationField)
            : $attribute;

        return "$attribute must match $confirmationAttribute.";
    }
}
