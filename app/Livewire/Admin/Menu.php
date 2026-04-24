<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\MenuItem; //Se utilizan datos de la tabla MenuItem

class Menu extends Component
{
    public function render()
   {
    //La variable raices busca un item en null en menu y lo ordena
    $raices = MenuItem::whereNull('parent_id')->orderBy('order')->get();
    
    //La variable recolecta
    $secciones = collect();
    
    //Busca los niveles para acomodarlos en el menu y se recolecta en secciones
    foreach ($raices as $raiz) {
        $raiz->nivel = 0;
        $secciones->push($raiz);
        
        $hijos = MenuItem::where('parent_id', $raiz->id)->orderBy('order')->get();
        foreach ($hijos as $hijo) {
            $hijo->nivel = 1;
            $secciones->push($hijo);
            
            $nietos = MenuItem::where('parent_id', $hijo->id)->orderBy('order')->get();
            foreach ($nietos as $nieto) {
                $nieto->nivel = 2;
                $secciones->push($nieto);
            }
        }
    }

    return view('livewire.admin.menu', compact('secciones'));
   }
};
