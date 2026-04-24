<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; //el modelo user usara todo el sistema de auntenticacion de laravel (usuario que puede iniciar sesion)
use Illuminate\Database\Eloquent\Relations\BelongsTo;//Este modelo pertenece a otro  
use Illuminate\Database\Eloquent\Relations\HasMany;//Este modelo tiene mucho de otros

class User extends Authenticatable
{
    //Datos protegidos para no aceptar alteracion de campos 
    protected $fillable = ['username', 'password', 'role_id', 'active'];

    //Oculta el dato
    protected $hidden = ['password'];

    //Protecion, pasa los datos a tipo hashed y boolean automaticamente (no manual como el hash)
    protected function casts(): array
    {
        return [
            'password' => 'hashed', 
            'active'   => 'boolean', //Convierte en 0/1 - True/False
        ];
    }

    //El usuario pertenece a un rol
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    //Un usuario tiene muchas secciones
    public function gestorSections(): HasMany
    {
        return $this->hasMany(GestorSection::class);
    }

    //Si el usuario es Admin entonces accedera con ese rol
    public function isAdmin(): bool
    {
        return $this->role->nombre === 'admin';
    }

    //Si el usuario es gestor entonces accedera con ese rol
    public function isGestor(): bool
    {
        return $this->role->nombre === 'gestor';
    }
}