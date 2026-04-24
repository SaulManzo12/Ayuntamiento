<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\MenuItem; //Usar datos de la tabla MenuItem
use App\Models\Document; //Usar datos de la tabla Document

class Documentos extends Component
{
    //Se obtienen datos y se envian a la vista cada vez que se carga 
public function render()
{
    //Variable que busca y obtiene de los elementos raiz en orden (sin padre)
    $raices = MenuItem::whereNull('parent_id')->orderBy('order')->get();
    
    //Coleccion que guarda las secciones 
    $secciones = collect();

    //Recorre 1 x 1 (raiz) para construir la jerarquia 
    foreach ($raices as $raiz) {
    //Obtiene a los hijos
    $hijos = MenuItem::where('parent_id', $raiz->id)->orderBy('order')->get();
    
    //Si no tiene hijos
    if ($hijos->isEmpty()) {
        // Entonces se le asigna el nivel 0 (el principal)
        $raiz->nivel = 0;
        //Se agrega a la lista de secciones
        $secciones->push($raiz);
        continue;
    }

    //Recorre cada hijo para checar si tiene nietos
    foreach ($hijos as $hijo) {
        //Obtiene los nietos
        $nietos = MenuItem::where('parent_id', $hijo->id)->orderBy('order')->get();
        
        //si no tiene nietos
        if ($nietos->isEmpty()) {
            // Nivel 1
            $hijo->nivel = 1;
            $secciones->push($hijo);
            continue;
        }

        foreach ($nietos as $nieto) {
            // Nivel 2
            $nieto->nivel = 2;
            $secciones->push($nieto);
        }
      }
    }
    
    $documentos = collect();
    $seccionActual = null;

    //Al dar click en seccion se debe de mostrar la seccion actual y los documentos que le pertenecen
    if (request('seccion')) {
        //Busca la seccion seleccionada
        $seccionActual = MenuItem::find(request('seccion'));
        //Obtiene los documentos relacionados a esa seccion
        $documentos = Document::where('menu_item_id', request('seccion'))
            ->orderBy('order')
            ->get();
    }

    //Se envian los datos a la vista
    return view('livewire.admin.documentos', compact('secciones', 'documentos', 'seccionActual'));
}
};

