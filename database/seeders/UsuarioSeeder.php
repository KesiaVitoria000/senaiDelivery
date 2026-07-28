<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(
            [
                'nome' => 'Adimin',
                'email' => 'adimin@lanchonete.com',
                'telefone' => '99999999',
                'password' => 'password',
                'tipo' => User::TIPO_ADMIN
            ]
            );
    }
}
