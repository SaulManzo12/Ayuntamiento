<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('admin-usuarios', \App\Livewire\Admin\Usuarios::class);
        Livewire::component('admin-dashboard', \App\Livewire\Admin\Dashboard::class);
        Livewire::component('admin-menu', \App\Livewire\Admin\Menu::class);
        Livewire::component('admin-documentos', \App\Livewire\Admin\Documentos::class);
        Livewire::component('gestor-dashboard', \App\Livewire\Gestor\Dashboard::class);
        Livewire::component('gestor-documentos', \App\Livewire\Gestor\Documentos::class);Livewire::component('admin-usuario-secciones', \App\Livewire\Admin\UsuarioSecciones::class);
        Livewire::component('admin-usuario-secciones', \App\Livewire\Admin\UsuarioSecciones::class);
    }
}
