<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

class NullableRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return true;
    }

    public function message(string $attribute): string
    {
        return '';
    }
}
