<?php

declare(strict_types=1);

namespace hstanleycrow\EasyPHPFormValidator;

use hstanleycrow\EasyPHPFormValidator\Rules\RuleInterface;
use hstanleycrow\EasyPHPFormValidator\ValidationException;

class Validator
{
    protected static array $ruleMap = [
        'required' => Rules\RequiredRule::class,
        'string' => Rules\StringRule::class,
        'integer' => Rules\IntegerRule::class,
        'min' => Rules\MinRule::class,
        'max' => Rules\MaxRule::class,
        'in' => Rules\InRule::class,
        'email' => Rules\EmailRule::class,
        'url' => Rules\UrlRule::class,
        'phone' => Rules\PhoneNumberRule::class,
        'svphone' => Rules\CustomRules\SvPhoneNumberRule::class,
        'confirmed' => Rules\ConfirmedRule::class,
        'decimal' => Rules\DecimalPlacesRule::class,
        'decimalNumber' => Rules\DecimalRule::class,
        'greaterThanZero' => Rules\GreaterThanZeroRule::class,
        'nullable' => Rules\NullableRule::class,
        'date' => Rules\DateRule::class,
        'after' => Rules\AfterDateRule::class,
        'afterOrEqual' => Rules\AfterOrEqualDateRule::class,
        'before' => Rules\BeforeDateRule::class,
        'beforeOrEqual' => Rules\BeforeOrEqualDateRule::class,
        'fileExtension' => Rules\FileExtensionRule::class,
    ];

    public static function extend(string $ruleName, string $ruleClass): void
    {
        self::$ruleMap[$ruleName] = $ruleClass;
    }

    public static function validate(array $data = [], array $rules = [], array $messages = []): void
    {
        $errors = [];

        foreach ($rules as $field => $ruleSet) :
            $rulesArray = explode('|', $ruleSet);
            $value = $data[$field] ?? null;

            if (in_array('nullable', $rulesArray, true) && ($value === null || $value === '')) :
                continue;
            endif;

            foreach ($rulesArray as $rule) :
                $parts = explode(':', $rule, 2);
                $ruleName = $parts[0];
                $parameter = $parts[1] ?? null;

                // `confirmed` without a parameter refers to the field itself: password -> password_confirmation
                if ($ruleName === 'confirmed' && $parameter === null) :
                    $parameter = $field;
                endif;

                if (isset(self::$ruleMap[$ruleName])) :
                    /** @var RuleInterface $ruleInstance */
                    $ruleInstance = ($parameter !== null)
                        ? new self::$ruleMap[$ruleName]($parameter)
                        : new self::$ruleMap[$ruleName];

                    if (!$ruleInstance->passes($value, $data)) :
                        $errors[$field][] =
                            array_key_exists($field . '.' . $ruleName, $messages)
                                ? $messages[$field . '.' . $ruleName]
                                : $ruleInstance->message($field);
                    endif;
                endif;
            endforeach;
        endforeach;

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
