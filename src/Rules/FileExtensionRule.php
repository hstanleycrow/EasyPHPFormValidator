<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class FileExtensionRule implements RuleInterface
{
    protected array $allowedExtensions;

    public function __construct(string $allowedExtensions)
    {
        $this->allowedExtensions = explode(',', $allowedExtensions);
    }

    public function passes(mixed $value, array $data = []): bool
    {
        if (!is_string($value) || $value === '') {
            return false;
        }

        $extension = pathinfo($value, PATHINFO_EXTENSION);
        return in_array($extension, $this->allowedExtensions);
    }

    public function message(string $attribute): string
    {
        $allowedExtensionsStr = implode(', ', $this->allowedExtensions);
        return "$attribute must have one of the following extensions: $allowedExtensionsStr.";
    }
}
