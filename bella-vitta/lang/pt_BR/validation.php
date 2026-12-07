<?php

// Mensagens de validação em português (APP_LOCALE=pt_BR).
return [
    'alpha' => 'O campo :attribute deve conter apenas letras.',
    'array' => 'O campo :attribute deve ser uma lista.',
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'email' => 'Informe um e-mail válido.',
    'exists' => 'O valor selecionado para :attribute é inválido.',
    'in' => 'O valor selecionado para :attribute é inválido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
        'array' => 'O campo :attribute não pode ter mais de :max itens.',
    ],
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
        'array' => 'O campo :attribute deve ter pelo menos :min itens.',
    ],
    'numeric' => 'O campo :attribute deve ser um valor numérico (ex.: 39,90).',
    'password' => [
        'min' => 'A senha deve ter pelo menos :min caracteres.',
    ],
    'regex' => 'O formato do campo :attribute é inválido.',
    'required' => 'O campo :attribute é obrigatório.',
    'size' => [
        'string' => 'O campo :attribute deve ter :size caracteres.',
    ],
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'Já existe um cadastro com este :attribute.',

    'custom' => [
        'cep' => ['regex' => 'Informe um CEP válido (ex.: 13010-000).'],
        'novo_cep' => ['regex' => 'Informe um CEP válido (ex.: 13010-000).'],
    ],

    'attributes' => [
        'name' => 'nome',
        'email' => 'e-mail',
        'password' => 'senha',
        'telefone' => 'telefone',
        'nome' => 'nome',
    ],
];
