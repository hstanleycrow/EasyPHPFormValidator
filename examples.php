<?php

use hstanleycrow\EasyPHPFormValidator\Validator;
use hstanleycrow\EasyPHPFormValidator\ValidationException;

error_reporting(E_ALL ^ E_WARNING);
ini_set('display_errors', '1');


require 'vendor/autoload.php';

$data = [
    'name' => 'Harold',
    'price' => 12.12,
    'numero' => "a",
    'age' => 49,
    'fruit' => 'apple',
    'email' => 'jeloumyfriend@gmail.com',
    'homepage' => 'https://harold.com/blog.mama',
    'telefono_fijo' => '22025562'
];
$rules = [
    'name' => 'required|string|min:3|max:10',
    'price' => 'required|decimal:2|greaterThanZero',
    'numero' => 'required|decimal:2|greaterThanZero',
    'age' => 'required|integer|min:18|max:50',
    'email' => 'required|email',
    'fruit' => 'required|in:apple,banana,orange',
    'homepage' => 'required|url',
    'telefono_fijo' => 'required|svphone:fix'
];

$messages = [
    'name.required' => 'El Nombre es obligatorio',
    'name.min' => 'El Nombre debe tener al menos 3 caracteres',
    'price.decimal' => 'El precio debe ser un decimal',
    'numero.decimal' => 'El numero debe ser un decimal',
    'numero.greaterThanZero' => 'El numero debe ser mayor que cero',
    'age.min' => "La edad debe ser 18 minimo",
    'age.max' => "La edad debe ser 30 maximo",
    'email.email' => "Debes introducir un email valido"
];

try {
    Validator::validate($data, $rules, $messages);
    echo "Validation passed!";
} catch (ValidationException $e) {
    echo $e->getMessage() . "\n";
    foreach ($e->getErrors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "$error\n";
        }
    }
}
