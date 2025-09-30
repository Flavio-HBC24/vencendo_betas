<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'teste@escola.com'],
            [
                'name' => 'Administrador',
                'cpf' => '000000000000',
                'password' => Hash::make('senhasegura123'),
                'tipo' => 'admin',
                'data_nascimento' => '2024-02-20',
                'tipo_sanguineo' => 'A',
                'responsavel' => null,
                'endereco' => 'rua teste',
                'telefone' => '00999999999',
       
       
            ]
        );
    }
}


