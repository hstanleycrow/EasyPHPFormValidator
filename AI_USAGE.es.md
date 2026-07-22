[English](AI_USAGE.md) | Español

# AI_USAGE.md — EasyPHPFormValidator

Spec técnica para que un asistente de IA use esta librería correctamente al generar código PHP.

## Qué es

Librería PHP de validación de formularios con sintaxis fluida al estilo Laravel:
las reglas se declaran como strings separados por `|` (`'required|string|min:3'`)
y las evalúa un `Validator::validate()` estático. Sin dependencias en tiempo de
ejecución más allá de PHP.

## Instalación

```bash
composer require hstanleycrow/easyphpformvalidator
```

```php
require 'vendor/autoload.php';
use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;
```

## Reglas de uso

1. **Namespace**: todo vive bajo `hstanleycrow\EasyPHPFormValidator\`. `Validator` y `ValidationException` están en la raíz del namespace. Las clases de reglas individuales están bajo `Rules\` (ej. `Rules\RequiredRule`), y `Rules\RuleInterface` es el contrato que implementa cada regla.
2. **`Validator::validate(array $data, array $rules, array $messages = []): void` es estático y void.** No retorna un booleano ni un array de errores. Lanza `ValidationException` si alguna regla falla, y no retorna nada (en silencio) si la validación pasa. **Siempre envolver la llamada en `try/catch (ValidationException $e)`** — a diferencia de un validador que retorna booleano, olvidar el `try/catch` significa que una validación fallida tumba el script con una excepción no capturada.
3. **Obtén los errores de la excepción, no de `Validator::validate()`.** `$e->getErrors()` retorna `[campo => [mensaje, ...]]` (un campo puede fallar varias reglas, así que cada valor siempre es un array de strings).
4. **Las reglas de un campo se encadenan con `|` dentro de un solo string**, no como array: `'name' => 'required|string|min:3|max:10'`. Un error común es olvidar el `|` entre nombres de regla (ej. `'required in:a,b'`) — el parser solo separa por `|` y `:`, así que un nombre de regla mal formado como `required in` no matchea nada en el mapa de reglas y se ignora en silencio, sin error, sin excepción.
5. **Las reglas con parámetro usan `regla:valor`.** Las reglas con múltiples parámetros usan una lista separada por coma después de los dos puntos (`in:apple,banana,orange`, `fileExtension:jpg,png`). No hay escape para comas dentro de un valor.
6. **Los mensajes custom se indexan como `campo.nombreDeRegla`**, no solo `campo`: `['name.required' => '...']`. Si un campo falla varias reglas y solo una tiene mensaje custom, las demás usan el `message()` por defecto de la regla.
7. **Los datos reales de formulario casi siempre son strings**, incluso para números (`$_POST['age']` es `'46'`, no `46`). Esta librería se construyó teniendo eso en cuenta: `integer`, `min`, `max`, `decimal` y `decimalNumber` aceptan strings numéricos y comparan por valor numérico cuando el dato es numérico. Solo los strings genuinamente no numéricos usan comparación por longitud de string en `min`/`max`.
8. **Las reglas que necesitan comparar contra otro campo** (como `confirmed`) reciben el array `$data` completo enviado como segundo argumento de `passes(mixed $value, array $data = [])`. Esta librería nunca lee `$_POST` directamente — siempre pasa tus datos explícitamente a `Validator::validate()`.
9. **Para agregar una regla custom, no edites el código fuente de la librería.** Implementa `RuleInterface` y regístrala con `Validator::extend(string $ruleName, string $ruleClass)` antes de llamar a `validate()`:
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
   ```
   `$ruleClass` debe ser el nombre de clase completamente calificado (un string), no una instancia.

## Ejemplo: flujo completo de validación

```php
use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;

// En un formulario real, $data vendría de $_POST — constrúyelo explícitamente,
// esta librería nunca lee superglobales por sí misma.
$data = [
    'name' => 'Harold',
    'email' => 'jeloumyfriend@gmail.com',
    'age' => '46',
    'password' => 'secret123',
    'password_confirmation' => 'secret123',
];

$rules = [
    'name' => 'required|string|min:3|max:50',
    'email' => 'required|email',
    'age' => 'required|integer|min:18',
    'password' => 'required|string|min:8|confirmed:password',
];

$messages = [
    'name.required' => 'El nombre es obligatorio',
    'email.email' => 'Debes introducir un email válido',
];

try {
    Validator::validate($data, $rules, $messages);
    // Todas las reglas pasaron — se puede persistir $data.
} catch (ValidationException $e) {
    // $e->getErrors() = ['campo' => ['mensaje', ...], ...]
    foreach ($e->getErrors() as $field => $errors) {
        foreach ($errors as $error) {
            echo $error . "\n";
        }
    }
}
```

## Referencia de reglas

| Regla | Parámetro | Notas |
|---|---|---|
| `required` | — | Falla con `null` o `''`. |
| `string` | — | Chequeo `is_string()`; un valor numérico como `46` (int) falla esta regla. |
| `integer` | — | Acepta `int` nativo y strings numéricos (`'46'`). |
| `min:valor` | numérico | Comparación numérica si el dato es numérico (incluye strings numéricos); longitud de string en otro caso. |
| `max:valor` | numérico | Misma lógica numérico-vs-longitud que `min`. |
| `in:a,b,c` | lista separada por coma | Coincidencia exacta con uno de los valores listados. |
| `email` | — | `FILTER_VALIDATE_EMAIL`. |
| `url` | — | Solo se aceptan esquemas `http`/`https`. |
| `phone` | — | 6–15 dígitos, `+` inicial opcional, espacios/guiones se eliminan antes de validar. |
| `confirmed:campo` | nombre de campo, opcional | Compara `$value` contra `$data[campo . '_confirmation']`. Sin parámetro usa el propio campo validado (`'password' => 'confirmed'` revisa `$data['password_confirmation']`). |
| `decimal:decimales` | int | Pasa con cero decimales O exactamente `decimales` decimales (no "como máximo"). |
| `decimalNumber` | — | Numérico y no un número entero (`12.5` pasa, `12` falla). |
| `greaterThanZero` | — | Numérico y `> 0`. |
| `nullable` | — | Si el valor es `null` o `''`, se saltan todas las reglas restantes de ese campo (incluida `required`). En caso contrario, el resto de la cadena se evalúa normalmente. |
| `date:formato` | string de formato de fecha, default `Y-m-d` | Usa `date_create_from_format`; rechaza cualquier string que no coincida exactamente al reconvertir. |
| `after:fecha` / `afterOrEqual:fecha` | string de fecha | Parseado con `DateTime`; una fecha de comparación mal formada en `$value` falla limpiamente (sin excepción). |
| `before:fecha` / `beforeOrEqual:fecha` | string de fecha | Igual que arriba. |
| `fileExtension:a,b,c` | lista separada por coma | Compara `pathinfo($value, PATHINFO_EXTENSION)`, sensible a mayúsculas/minúsculas. |
| `svphone:fix` / `svphone:mov` | `fix` o `mov` | Números telefónicos de El Salvador: 8 dígitos, `fix` requiere que empiece con `2`, `mov` requiere que empiece con `6`/`7`/`8`. Cualquier otro valor de parámetro siempre falla. |

## Errores comunes a evitar

| Error | Por qué falla | Corrección |
|---|---|---|
| `'fruit' => 'required in:a,b,c'` | Falta el `\|` — el string completo se trata como un nombre de regla desconocido y se ignora en silencio | `'fruit' => 'required\|in:a,b,c'` |
| Llamar `Validator::validate(...)` sin `try/catch` | Lanza excepción al fallar en vez de retornar `false` | Siempre envolver en `try { ... } catch (ValidationException $e) { ... }` |
| Leer errores como `$errors['name']` (un solo string) | `getErrors()` siempre anida los mensajes en un array por campo | Iterar `$e->getErrors()[$field]` como array |
| Mensaje custom indexado como `'name' => '...'` | Las claves de mensaje deben ser `'campo.nombreDeRegla'` | Usar `'name.required' => '...'` |
| Asumir que `decimal:2` rechaza números enteros | La parte decimal es opcional en el regex; `5` pasa `decimal:2` | Combinar con `decimalNumber` si necesitas rechazar enteros |
| `confirmed` (con o sin parámetro) cuando falta `password_confirmation` en `$data` | `passes()` compara contra `$data['password_confirmation'] ?? null`, así que una clave faltante simplemente hace fallar la regla (sin excepción) | Asegurar que el campo de confirmación esté incluido en el array `$data` pasado a `validate()` |
| `Validator::extend('x', AlgunaClase::class)` donde `AlgunaClase` no implementa `RuleInterface` | El mapa de reglas la guarda igual, pero la instanciación solo falla cuando esa regla realmente se usa, y las llamadas a `passes()`/`message()` fallarán en tiempo de ejecución | Siempre implementar `RuleInterface` en las clases de regla custom |
| `svphone:cell` (o cualquier valor distinto de `fix`/`mov`) | La regla no valida su propio parámetro; un tipo no reconocido siempre retorna `false` | Solo pasar `fix` o `mov` |

## Testing

```bash
composer test
```

PHPUnit 11, tests en `tests/Rules/` (uno por regla, camino feliz + caso límite/error) y `tests/ValidatorTest.php` para comportamiento de integración (mensajes custom, reglas cross-field, `extend()`).
