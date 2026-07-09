<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator\Rules;

interface RuleInterface
{
    public function passes(mixed $value, array $data = []): bool;
    public function message(string $attribute): string;
}
