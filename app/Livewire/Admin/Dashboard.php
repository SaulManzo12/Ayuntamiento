<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User; //Modelo para usar datos de la tabla User
use App\Models\MenuItem; //Usar datos de la tabla MenuItem
use App\Models\Document; //Usar datos de la tabla Document

class Dashboard extends Component
{
    public function render()
    {
        //Cargar la vista del dashboard del admin al igual que cargar los datos de total usuarios, gestores, secciones y docs.
        return view('livewire.admin.dashboard', [
            'totalUsuarios'   => User::count(), //En la variable totalUsuarios cargar la cuenta total de usuarios
            'totalGestores'   => User::whereHas('role', fn($q) => $q->where('nombre', 'gestor'))->count(),
            'totalSecciones'  => MenuItem::count(),
            'totalDocumentos' => Document::count(),
        ]);
    }
}