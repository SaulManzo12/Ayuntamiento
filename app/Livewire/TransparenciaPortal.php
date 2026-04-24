<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MenuItem;
use App\Models\Document;

class TransparenciaPortal extends Component
{
    // Ítem de menú actualmente seleccionado
    public ?int $activeMenuId = null;

    // Nombre para el header y breadcrumb
    public string $pageTitle    = 'Inicio';
    public string $headerTitle  = 'Transparencia';

    // Breadcrumb como arreglo (la ruta que se ve) 
    public array $breadcrumb = [];

    // Menús abiertos en desktop cerrados
    public array $openMenuIds = [];

    // Documentos visibles cerrados
    public array $documents = [];

    // Vista de inicio activada
    public bool $showWelcome = true;

    //Cuando cargue la página, muestra el inicio
    public function mount(): void
    {
        $this->loadWelcome();
    }

    //Acciones del menu

    //Abre y cierra menu
    public function toggleMenu(int $menuId): void
    {
        //Si ya esta abierto el menu, se cierra
        if (in_array($menuId, $this->openMenuIds)) {
            $this->openMenuIds = array_values(array_diff($this->openMenuIds, [$menuId]));
        } else {
            //sino, abre el seleccionado
            $this->openMenuIds[] = $menuId;
        }
    }

    //Seleccionar Item del menu
    public function selectItem(int $menuId): void
    {
        //Cuando el usuario selecciona un item del menu, éste busca su raiz
        $item = MenuItem::with('parent.parent')->find($menuId);

        //Si el seleccionado se muestra entonces se activa el menu y se desactiva la vista de inicio
        if (! $item) return;

        $this->activeMenuId = $menuId;
        $this->showWelcome  = false;

        // Construir breadcrumb dinámico
        $this->buildBreadcrumb($item);

        // Título de la página
        $this->pageTitle   = $this->buildPageTitle($item);
        $this->headerTitle = $item->parent?->parent?->label ?? $item->parent?->label ?? $item->label;

        // Cargar documentos desde BD
        $this->documents = Document::where('menu_item_id', $menuId)
            ->where('active', true)
            ->orderBy('order')
            ->get()
            ->map(fn($d) => [ //Convertir cada doc en lo sig.
                'id'       => $d->id,
                'title'    => $d->title,
                'filename' => $d->filename,
                'url'      => $d->url,
            ])
            ->toArray();

        // Asegurarse de que los padres estén abiertos
        $this->ensureParentsOpen($item);
    }

   //Volver a la pantalla de inicio (Reinicia todo)
    public function loadWelcome(): void
    {
        $this->showWelcome  = true;
        $this->activeMenuId = null;
        $this->documents    = [];
        $this->pageTitle    = 'Inicio';
        $this->headerTitle  = 'Transparencia';
        $this->breadcrumb   = [['label' => 'Inicio', 'id' => null]];
    }

    //Funcion construir navegacion
    private function buildBreadcrumb(MenuItem $item): void
    {
        //La navegacion comienza vacio
        $crumbs = [];

        //Empieza desde el item actual
        $current = $item;
        //Mientras exista un nivel
        while ($current) {
            array_unshift($crumbs, ['label' => $current->label, 'id' => $current->id]);
            $current = $current->parent;
        }

        //Agrega lo ingresado de navegacion ($crumbs) dejando el inicio al comienzo
        array_unshift($crumbs, ['label' => 'Inicio', 'id' => null]);

        //La navegacion es crumbs
        $this->breadcrumb = $crumbs;
    }

    //funcion que define el título
    private function buildPageTitle(MenuItem $item): string
    {
        // Si tiene abuelo: "Label Padre – Label Item" (ej. "Cuenta Pública 2021") Busca la raíz
        if ($item->parent?->parent) {
            return $item->label . ' ' . $item->parent->label; //Devolver esto
        }

        //sino, esto
        return $item->label;
    }

    //Funcion que controla el menu visual
    private function ensureParentsOpen(MenuItem $item): void
    {
        //Comienza por el padre
        $current = $item->parent;
        //Mientras haya un padre el array debe de abrir el menu seleccionado
        while ($current) {
            if (! in_array($current->id, $this->openMenuIds)) {
                $this->openMenuIds[] = $current->id;
            }
            $current = $current->parent;
        }
    }

    public function render()
    {
        $menuItems = MenuItem::with(['children.children'])
            ->root()
            ->get();

        return view('livewire.transparencia-portal', [
            'menuItems' => $menuItems,
        ])->layout('layouts.app');
    }
}
