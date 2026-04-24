<?php

namespace App\Livewire\Gestor;

use Livewire\Component;
use App\Models\GestorSection; //Llama al uso de bd
use App\Models\MenuItem;
use App\Models\Document;

class Documentos extends Component
{
    public function render()
    {
    
        $secciones = GestorSection::with('menuItem')
            ->where('user_id', auth()->id())
            ->get();

        $documentos = [];
        $seccionActual = null;

        if (request('seccion')) {
            $tieneAcceso = $secciones->where('menu_item_id', request('seccion'))->isNotEmpty();
            if ($tieneAcceso) {
                $seccionActual = MenuItem::find(request('seccion'));
                $documentos = Document::where('menu_item_id', request('seccion'))
                    ->orderBy('order')
                    ->get();
            }
        }

        return view('livewire.gestor.documentos', compact('secciones', 'documentos', 'seccionActual'));
    }
}