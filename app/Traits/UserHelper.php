<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait UserHelper
{
    /**
     * Obtém o usuário logado ou cria um usuário padrão
     */
    protected function getCurrentUser(): User
    {
        $user = Auth::user();
        if (!$user) {
            $user = User::first();
            if (!$user) {
                $user = User::create([
                    'name' => 'Administrador',
                    'email' => 'admin@example.com',
                    'password' => bcrypt('password'),
                ]);
            }
        }
        return $user;
    }

    /**
     * Obtém o ID do usuário logado ou de um usuário padrão
     */
    protected function getCurrentUserId(): int
    {
        return $this->getCurrentUser()->id;
    }
}
