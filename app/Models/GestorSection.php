<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; //Permite interactuar con los datos de la tabla
use Illuminate\Database\Eloquent\Relations\BelongsTo; //Tabla hija que puede referenciar a tabla padre

class GestorSection extends Model
{
    //Tabla de gestor_secciones, 
    protected $table = 'gestor_secciones';
    //Asignar usuario con seccion(es) del menu
    protected $fillable = ['user_id', 'menu_item_id'];

    //Esta funcion pertenece al usuario
    public function user(): BelongsTo
    {
        //Esto pertenece a 1 usuario (registro de la tabla User q pasa por el modelo)
        return $this->belongsTo(User::class);
    }

    public function menuItem(): BelongsTo
    {
        //Esto pertenece a 1 menu (registro de la tabla MenuItem)
        return $this->belongsTo(MenuItem::class);
    }
}
