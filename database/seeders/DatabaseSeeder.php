<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cria Super Admin padrão
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'superadmin',
                'must_change_password' => true,
            ]
        );

        // Cria um aprovador de exemplo
        User::firstOrCreate(
            ['email' => 'approver@example.com'],
            [
                'name' => 'Aprovador',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'approver',
                'must_change_password' => true,
            ]
        );

        // Cria um usuário comum de exemplo
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Usuário Padrão',
                'password' => Hash::make('ChangeMe123!'),
                'role' => 'user',
                'must_change_password' => true,
            ]
        );
    }
}
