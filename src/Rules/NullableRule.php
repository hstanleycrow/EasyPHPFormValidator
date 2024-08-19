<?php

namespace hstanleycrow\FormValidator\Rules;

use hstanleycrow\FormValidator\Rules\RuleInterface;

class NullableRule implements RuleInterface
{
    public function passes($value): bool
    {
        // Siempre retorna true porque el valor puede ser nulo o vacío.
        return true;
    }

    public function message($attribute): string
    {
        // No se necesita un mensaje de error porque esta regla permite el valor nulo.
        return '';
    }
}
