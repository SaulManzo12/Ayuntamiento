<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; //Permite interactuar con los datos de la tabla (BD)
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    //Datos protegidos que entran
    protected $fillable = ['nombre', 'descripcion'];

    public function users(): HasMany
    {
        //Los campos pertenecen a muchos usuarios
        return $this->hasMany(User::class);
    }
}
