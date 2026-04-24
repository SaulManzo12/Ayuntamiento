<?php

namespace App\Livewire\Gestor;

use Livewire\Component;
use App\Models\GestorSection;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.gestor.dashboard', [
            'secciones' => GestorSection::with(['menuItem.documents'])
                ->where('user_id', auth()->id())
                ->get(),
        ]);
    }
}