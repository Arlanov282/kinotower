<?php

// Русские сообщения валидации (используемые в проекте правила)
return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'email' => 'Поле «:attribute» должно быть корректным email.',
    'array' => 'Поле «:attribute» должно быть списком.',
    'boolean' => 'Поле «:attribute» должно быть да/нет.',
    'date' => 'Поле «:attribute» должно быть датой.',
    'unique' => 'Такое значение поля «:attribute» уже существует.',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'not_in' => 'Выбранное значение поля «:attribute» недопустимо.',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'min' => [
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
        'string' => 'Поле «:attribute» должно содержать не менее :min символов.',
    ],
    'max' => [
        'numeric' => 'Поле «:attribute» должно быть не больше :max.',
        'string' => 'Поле «:attribute» должно содержать не более :max символов.',
    ],
    'between' => [
        'numeric' => 'Поле «:attribute» должно быть от :min до :max.',
    ],

    'attributes' => [
        'name' => 'Название',
        'email' => 'Email',
        'password' => 'Пароль',
    ],
];
