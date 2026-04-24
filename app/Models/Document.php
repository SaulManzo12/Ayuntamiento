<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; //Eloquent model permite interactuar con los datos de la tabla (crear, leer, actualizar, borrar) 
use Illuminate\Database\Eloquent\Relations\BelongsTo; //esta tabla hija referencia a la tabla padre (otro modelo) por medio de una llave foranea, permitiendo acceder al modelo principal por medio del secundario
use Illuminate\Support\Facades\Storage; //Para trabajar con archivos guardados

//Modelo llamado documento (representa una tabla en la base de datos)
class Document extends Model
{
    //Protege que información entra. Cada documento debe tener estos campos , sino (de que tiene uno de más y no esta en esta lista), laravel lo bloquea por seguridad
    protected $fillable = ['title', 'filename', 'file_path', 'menu_item_id', 'order', 'active'];


    //Funcion que relaciona con MenuItem (el modelo/la otra tabla)
    public function menuItem(): BelongsTo
    {
        //Mostrar si el documento -> pertenece a (menu principal (el modelo))
        return $this->belongsTo(MenuItem::class);
    }

    //Funcion Conseguir el url del atributo
    public function getUrlAttribute(): string
    {
        //Convierte la ruta interna del documento en una url publica desde el navegador
        return Storage::url($this->file_path);
    }
}
