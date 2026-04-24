<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\GestorSection;
use App\Models\MenuItem;
use App\Models\User;

class UsuarioSecciones extends Component
{
    public int $userId; //Usuario
    public int $menuItemId = 0; //Seccion

    //Guardar id del usuario
    public function mount(int $userId): void
    {
        $this->userId = $userId;
    }

    public function asignarSeccion(): void
    {
        $this->validate([
            'menuItemId' => 'required|not_in:0', //Seleccionar una seccion q no puede ser 0 pq no hay
        ], [
            'menuItemId.not_in' => 'Selecciona una sección.', 
        ]);

        //Se asigna seccion e id a la variable
        GestorSection::firstOrCreate([
            'user_id'      => $this->userId,
            'menu_item_id' => $this->menuItemId,
        ]);

        //Limpiar despues de asignar
        $this->menuItemId = 0;
    }

    //La variable gestorsection va a buscar el id y eliminar
    public function quitarSeccion(int $gestorSectionId): void
    {
        GestorSection::find($gestorSectionId)->delete();
    }

    public function render()
    {
        $user = User::find($this->userId);

        $seccionesAsignadas = GestorSection::with('menuItem.parent.parent')
            ->where('user_id', $this->userId)
            ->get();

        $raices = MenuItem::whereNull('parent_id')->orderBy('order')->get();
        $todasSecciones = collect();

        foreach ($raices as $raiz) {
            $hijos = MenuItem::where('parent_id', $raiz->id)->orderBy('order')->get();

            if ($hijos->isEmpty()) {
                $raiz->nivel = 0;
                $todasSecciones->push($raiz);
                continue;
            }

            foreach ($hijos as $hijo) {
                $nietos = MenuItem::where('parent_id', $hijo->id)->orderBy('order')->get();

                if ($nietos->isEmpty()) {
                    $hijo->nivel = 1;
                    $todasSecciones->push($hijo);
                    continue;
                }

                foreach ($nietos as $nieto) {
                    $nieto->nivel = 2;
                    $todasSecciones->push($nieto);
                }
            }
        }

        return view('livewire.admin.usuario-secciones', compact('user', 'seccionesAsignadas', 'todasSecciones'));
    }
}