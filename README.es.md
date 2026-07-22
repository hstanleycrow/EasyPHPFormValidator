[English](README.md) | Español

# EasyPHPFormValidator
Librería PHP ligera para validar entradas de formularios, con sintaxis fluida al estilo Laravel.

## Requisitos
- PHP 8.2 o superior
- Composer

La librería no tiene dependencias en tiempo de ejecución más allá de PHP.

## Instalación
```bash
composer require hstanleycrow/easyphpformvalidator
```

## Ejemplo rápido

```php
use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;

require 'vendor/autoload.php';

$data = [
    'name' => 'Harold',
    'email' => 'jeloumyfriend@gmail.com',
    'age' => '46',
];

$rules = [
    'name' => 'required|string|min:3|max:10',
    'email' => 'required|email',
    'age' => 'required|integer|min:18',
];

try {
    Validator::validate($data, $rules);
    echo 'Validation passed!';
} catch (ValidationException $e) {
    foreach ($e->getErrors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "$error\n";
        }
    }
}
```

Las reglas de un mismo campo se encadenan con `|`. Las reglas con parámetro
usan `regla:valor` (ej. `min:3`, `in:apple,banana,orange`).

## Mensajes de error personalizados

Pasa un tercer array `$messages` con claves `campo.regla`:

```php
Validator::validate($data, $rules, [
    'name.required' => 'El nombre es obligatorio',
    'email.email' => 'Debes introducir un email válido',
]);
```

## Reglas disponibles

| Regla | Descripción |
|---|---|
| `required` | El valor debe estar presente y no ser un string vacío. |
| `string` | El valor debe ser un string. |
| `integer` | El valor debe ser un entero, o un string numérico que represente uno. |
| `min:valor` | Valor numérico mínimo si el dato es numérico (incluye strings numéricos como `'46'`), si no, longitud mínima de string. |
| `max:valor` | Valor numérico máximo si el dato es numérico (incluye strings numéricos como `'46'`), si no, longitud máxima de string. |
| `in:a,b,c` | El valor debe ser una de las opciones separadas por coma. |
| `email` | El valor debe ser un email válido. |
| `url` | El valor debe ser una URL `http`/`https` válida. |
| `phone` | El valor debe ser un número de teléfono (6 a 15 dígitos, `+` inicial opcional). |
| `confirmed:campo` | El valor debe coincidir con `campo_confirmation` en el mismo array de datos. El parámetro es opcional: `confirmed` a secas usa el propio campo validado (`password` → `password_confirmation`). |
| `decimal:decimales` | El valor debe ser numérico, sin parte decimal o con exactamente `decimales` dígitos decimales. |
| `decimalNumber` | El valor debe ser numérico y no un número entero. |
| `greaterThanZero` | El valor debe ser numérico y mayor que cero. |
| `nullable` | Marca un campo como opcional: si el valor es `null` o `''`, se saltan las reglas restantes de ese campo (incluida `required`). |
| `date:formato` | El valor debe ser una fecha válida en `formato` (default `Y-m-d`). |
| `after:fecha` | El valor debe ser una fecha estrictamente posterior a `fecha`. |
| `afterOrEqual:fecha` | El valor debe ser una fecha igual o posterior a `fecha`. |
| `before:fecha` | El valor debe ser una fecha estrictamente anterior a `fecha`. |
| `beforeOrEqual:fecha` | El valor debe ser una fecha igual o anterior a `fecha`. |
| `fileExtension:a,b,c` | La extensión del valor debe ser una de las opciones dadas. |
| `svphone:fix\|mov` | Regla custom de ejemplo: valida números fijos (`fix`) o móviles (`mov`) de El Salvador. |

## Extender con reglas custom

Registra una regla custom en tiempo de ejecución con `Validator::extend()`, sin
tocar el código fuente de la librería:

```php
use hstanleycrow\EasyPHPFormValidator\Rules\RuleInterface;
use hstanleycrow\EasyPHPFormValidator\Validator;

class EvenNumberRule implements RuleInterface
{
    public function passes(mixed $value, array $data = []): bool
    {
        return is_numeric($value) && ((int) $value) % 2 === 0;
    }

    public function message(string $attribute): string
    {
        return "$attribute must be an even number.";
    }
}

Validator::extend('evenNumber', EvenNumberRule::class);

Validator::validate(['quantity' => 3], ['quantity' => 'evenNumber']);
// lanza ValidationException: "quantity must be an even number."
```

Cualquier regla que necesite comparar contra otro campo (como `confirmed`)
recibe el array completo de datos enviados como segundo argumento de `passes()`.

## Métodos públicos

### Validator
| Método | Descripción |
|---|---|
| `Validator::validate(array $data, array $rules, array $messages = []): void` | Valida `$data` contra `$rules`. Lanza `ValidationException` si alguna regla falla. |
| `Validator::extend(string $ruleName, string $ruleClass): void` | Registra una clase de regla custom (debe implementar `RuleInterface`) bajo `$ruleName`. |

### ValidationException
| Método | Descripción |
|---|---|
| `getErrors(): array` | Devuelve los errores como `[campo => [mensaje, ...]]`. |

### RuleInterface
| Método | Descripción |
|---|---|
| `passes(mixed $value, array $data = []): bool` | Devuelve si `$value` cumple la regla. `$data` es el array completo de datos enviados. |
| `message(string $attribute): string` | Devuelve el mensaje de error por defecto para `$attribute`. |

## Tests

```bash
composer test
```

Ver [tests/](tests/) para los casos cubiertos (camino feliz y errores) por regla.

## Documentación para asistentes de IA

Ver [AI_USAGE.es.md](AI_USAGE.es.md).
