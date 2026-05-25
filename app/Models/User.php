<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relación con órdenes
     */
    public function ordenes()
    {
        return $this->hasMany(Orden::class);
    }

    /**
     * Verificar si es admin
     */
    public function esAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Verificar si es cocinero
     */
    public function esCocinero()
    {
        return $this->role === 'cocinero';
    }

    /**
     * Verificar si es cliente
     */
    public function esCliente()
    {
        return $this->role === 'cliente';
    }
}
