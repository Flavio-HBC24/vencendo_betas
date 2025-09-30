<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'max' => [
        'string' => 'O campo :attribute não pode ter mais que :max caracteres.',
    ],
    'min' => [
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'email' => 'O campo :attribute deve ser um e-mail válido.',
    'unique' => 'O :attribute já está em uso.',
    'confirmed' => 'A confirmação de :attribute não confere.',
    'date' => 'O campo :attribute deve ser uma data válida.',

    // Nome amigável para os atributos
    'attributes' => [
        'name' => 'nome',
        'cpf' => 'CPF',
        'data_nascimento' => 'data de nascimento',
        'tipo_sanguineo' => 'tipo sanguíneo',
        'responsavel' => 'responsável',
        'endereco' => 'endereço',
        'telefone' => 'telefone',
        'email' => 'e-mail',
        'password' => 'senha',
        'password_confirmation' => 'confirmação de senha',
    ],
];

?>