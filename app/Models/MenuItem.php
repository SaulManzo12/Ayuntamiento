<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; //BD
use Illuminate\Database\Eloquent\Relations\HasMany; //Padre de otras tablas - 1 a muchos
use Illuminate\Database\Eloquent\Relations\BelongsTo; //Indica que este modelo o tabla pertene a otro o estan relaciondas por llave foranea


class MenuItem extends Model
{
    //Protección. Si el doc tiene un campo de más registrado, es bloqueado.
    protected $fillable = ['name', 'label', 'icon', 'parent_id', 'order', 'active'];

   //Funcion hijos : 1 a muchos (que tiene muchos documentos de una seccion)
    public function children(): HasMany
    {
        //Devolver los documentos hijos del padre id de menuitem ordenados
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

    //Dice: "Este registro/doc pertenece a: ID al que esta conectado en MenuItem por medio de parent (foranea)
    public function parent(): BelongsTo
    {
        //Mostrar el que se conecta por medio de la llave foránea
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    //Documentos uno a muchos
    public function documents(): HasMany
    {
        //Esta opcion del menu tiene muchos documentos y quiero los que estan relacionados por foranea en orden
        return $this->hasMany(Document::class)->orderBy('order');
    }


    //ScopeRoot (consulta en construccion)
    public function scopeRoot($query)
    {
        //Devolver la consulta donde el parent_id sea null, este activado y en orden. (muestra los principales)
        return $query->whereNull('parent_id')->where('active', true)->orderBy('order');
    }
}
