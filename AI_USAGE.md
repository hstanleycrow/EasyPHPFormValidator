English | [Español](AI_USAGE.es.md)

# AI_USAGE.md — EasyPHPFormValidator

Technical spec for an AI assistant to use this library correctly when generating PHP code.

## What it is

A PHP form-validation library with a fluent, Laravel-like rule syntax: rules are
declared as pipe-separated strings (`'required|string|min:3'`) evaluated by a
static `Validator::validate()`. No runtime dependencies beyond PHP.

## Installation

```bash
composer require hstanleycrow/easyphpformvalidator
```

```php
require 'vendor/autoload.php';
use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;
```

## Usage rules

1. **Namespace**: everything lives under `hstanleycrow\EasyPHPFormValidator\`. `Validator` and `ValidationException` sit at the namespace root. Individual rule classes are under `Rules\` (e.g. `Rules\RequiredRule`), and `Rules\RuleInterface` is the contract every rule implements.
2. **`Validator::validate(array $data, array $rules, array $messages = []): void` is static and void.** It does not return a boolean or an errors array. It throws `ValidationException` if any rule fails, and returns nothing (silently) if validation passes. **Always wrap the call in `try/catch (ValidationException $e)`** — unlike a boolean-returning validator, forgetting the `try/catch` means a failed validation crashes the script with an uncaught exception.
3. **Get the errors from the exception, not from `Validator::validate()`.** `$e->getErrors()` returns `[field => [message, ...]]` (one field can have multiple failed rules, so each value is always an array of strings).
4. **Rules for one field are chained with `|` inside a single string**, not as an array: `'name' => 'required|string|min:3|max:10'`. A common mistake is forgetting the `|` between rule names (e.g. `'required in:a,b'`) — the parser only ever splits on `|` and `:`, so a malformed rule name like `required in` silently matches nothing in the rule map and is skipped, no error, no exception.
5. **Rules with a parameter use `rule:value`.** Rules with multiple parameters use a comma-separated list after the colon (`in:apple,banana,orange`, `fileExtension:jpg,png`). There is no escaping for commas inside a value.
6. **Custom messages are keyed `field.ruleName`**, not just `field`: `['name.required' => '...']`. If a field fails multiple rules and only one has a custom message, the others fall back to the rule's default `message()`.
7. **Real form input is almost always strings**, even for numbers (`$_POST['age']` is `'46'`, not `46`). This library was built with that in mind: `integer`, `min`, `max`, `decimal`, and `decimalNumber` all accept numeric strings and compare by numeric value when the input is numeric. Only genuinely non-numeric strings fall back to string-length comparison for `min`/`max`.
8. **Rules that need to compare against another field** (like `confirmed`) receive the *entire* submitted `$data` array as the second argument of `passes(mixed $value, array $data = [])`. This library never reads `$_POST` directly — always pass your data explicitly to `Validator::validate()`.
9. **To add a custom rule, do not edit the library's source.** Implement `RuleInterface` and register it with `Validator::extend(string $ruleName, string $ruleClass)` before calling `validate()`:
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
   `$ruleClass` must be the fully qualified class name (a string), not an instance.

## Example: full validation flow

```php
use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;

// In a real form, $data would come from $_POST — build it explicitly,
// this library never reads superglobals itself.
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
    'name.required' => 'Name is required',
    'email.email' => 'Provide a valid email address',
];

try {
    Validator::validate($data, $rules, $messages);
    // All rules passed — safe to persist $data.
} catch (ValidationException $e) {
    // $e->getErrors() = ['field' => ['message', ...], ...]
    foreach ($e->getErrors() as $field => $errors) {
        foreach ($errors as $error) {
            echo $error . "\n";
        }
    }
}
```

## Rule reference

| Rule | Parameter | Notes |
|---|---|---|
| `required` | — | Fails on `null` or `''`. |
| `string` | — | `is_string()` check; a numeric value like `46` (int) fails this. |
| `integer` | — | Accepts native `int` and numeric strings (`'46'`). |
| `min:value` | numeric | Numeric comparison if input is numeric (including numeric strings); string length otherwise. |
| `max:value` | numeric | Same numeric-vs-length logic as `min`. |
| `in:a,b,c` | comma list | Exact match against one of the listed values. |
| `email` | — | `FILTER_VALIDATE_EMAIL`. |
| `url` | — | Only `http`/`https` schemes are accepted. |
| `phone` | — | 6–15 digits, optional leading `+`, spaces/dashes stripped before checking. |
| `confirmed:field` | field name, optional | Compares `$value` against `$data[field . '_confirmation']`. Without a parameter it defaults to the validated field itself (`'password' => 'confirmed'` checks `$data['password_confirmation']`). |
| `decimal:places` | int | Passes with zero decimals OR exactly `places` decimals (not "at most"). |
| `decimalNumber` | — | Numeric and not a whole number (`12.5` passes, `12` fails). |
| `greaterThanZero` | — | Numeric and `> 0`. |
| `nullable` | — | If the value is `null` or `''`, every remaining rule for that field is skipped (including `required`). Otherwise the rest of the chain runs normally. |
| `date:format` | date format string, default `Y-m-d` | Uses `date_create_from_format`; rejects any string that doesn't round-trip exactly. |
| `after:date` / `afterOrEqual:date` | date string | Parsed with `DateTime`; a malformed comparison date in `$value` fails cleanly (no exception). |
| `before:date` / `beforeOrEqual:date` | date string | Same as above. |
| `fileExtension:a,b,c` | comma list | Compares `pathinfo($value, PATHINFO_EXTENSION)`, case-sensitive. |
| `svphone:fix` / `svphone:mov` | `fix` or `mov` | Salvadoran phone numbers: 8 digits, `fix` requires leading `2`, `mov` requires leading `6`/`7`/`8`. Any other parameter value always fails. |

## Common errors to avoid

| Error | Why it fails | Fix |
|---|---|---|
| `'fruit' => 'required in:a,b,c'` | Missing `\|` — the whole string is treated as one unknown rule name and silently ignored | `'fruit' => 'required\|in:a,b,c'` |
| Calling `Validator::validate(...)` without `try/catch` | It throws on failure instead of returning `false` | Always wrap in `try { ... } catch (ValidationException $e) { ... }` |
| Reading errors as `$errors['name']` (a single string) | `getErrors()` always nests messages in an array per field | Iterate `$e->getErrors()[$field]` as an array |
| Custom message keyed `'name' => '...'` | Message keys must be `'field.ruleName'` | Use `'name.required' => '...'` |
| Assuming `decimal:2` rejects whole numbers | The decimal part is optional in the regex; `5` passes `decimal:2` | Combine with `decimalNumber` if you need to reject whole numbers |
| `confirmed` (with or without parameter) when `password_confirmation` is missing from `$data` | `passes()` compares against `$data['password_confirmation'] ?? null`, so a missing key just fails the rule (no exception) | Make sure the confirmation field is included in the `$data` array passed to `validate()` |
| `Validator::extend('x', SomeClass::class)` where `SomeClass` doesn't implement `RuleInterface` | The rule map stores it, but instantiation only fails when that rule name is actually used, and `passes()`/`message()` calls will error at runtime | Always implement `RuleInterface` on custom rule classes |
| `svphone:cell` (or any value other than `fix`/`mov`) | The rule doesn't validate its own parameter; an unrecognized type always returns `false` | Only pass `fix` or `mov` |

## Testing

```bash
composer test
```

PHPUnit 11, tests in `tests/Rules/` (one per rule, happy path + edge/error case) and `tests/ValidatorTest.php` for integration behavior (custom messages, cross-field rules, `extend()`).
