<?php

declare(strict_types=1);

function validate_abonado(array $input): array
{
    $data = [
        'first_name' => trim((string) ($input['first_name'] ?? '')),
        'last_name' => trim((string) ($input['last_name'] ?? '')),
        'email' => trim((string) ($input['email'] ?? '')),
        'age' => trim((string) ($input['age'] ?? '')),
    ];
    $errors = [];

    foreach (['first_name' => 'El nombre', 'last_name' => 'El apellido'] as $field => $label) {
        if ($data[$field] === '') {
            $errors[$field] = $label . ' es obligatorio.';
        } elseif (mb_strlen($data[$field]) > 30) {
            $errors[$field] = $label . ' no puede tener más de 30 caracteres.';
        }
    }

    if ($data['email'] === '') {
        $errors['email'] = 'El email es obligatorio.';
    } elseif (mb_strlen($data['email']) > 50) {
        $errors['email'] = 'El email no puede tener más de 50 caracteres.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'El email no tiene un formato válido.';
    }

    $age = filter_var($data['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]);

    if ($data['age'] === '') {
        $errors['age'] = 'La edad es obligatoria.';
    } elseif ($age === false) {
        $errors['age'] = 'La edad debe ser un número entero entre 1 y 120.';
    } else {
        $data['age'] = $age;
    }

    return [$data, $errors];
}