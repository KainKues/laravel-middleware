<?php

namespace App\Models;

use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject; // Импортируем контракт
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    // Метод возвращает первичный ключ пользователя (ID)
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Метод позволяет добавить свои данные в Payload токена (например, роль)
    public function getJWTCustomClaims()
    {
        return [
            'id' => $this->id,
            'email' => $this->email
        ];
    }
}
