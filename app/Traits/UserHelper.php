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
        return Auth::user() ?? User::firstOrFail();
    }

    /**
     * Obtém o ID do usuário logado ou de um usuário padrão
     */
    protected function getCurrentUserId(): int
    {
        return $this->getCurrentUser()->id;
    }
}
