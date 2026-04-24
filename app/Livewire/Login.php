<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth; //Auth sistema de auntenticación de laravel

class Login extends Component
{
    //Guardan lo q el usuario escribe en el formulario conectado a la vista login
    public string $username = '';
    public string $password = '';
    public string $error = '';

    public function login(): void
    {
        //A fuerzas pide ambos campos llenados
        $this->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        //Intenta autenticar al usuario comparando lo ingresado con la base de datos (incluye comparación de la contraseña hasheada) Si falla, no inicia sesión
        if (!Auth::attempt(['username' => $this->username, 'password' => $this->password])) {
            $this->error = 'Usuario o contraseña incorrectos.';
            return;
        }

        //Obtiene al usuario que acaba de ser autenticado
        $user = Auth::user();

        //Verificacion manual sensible del username
        if ($user->username != $this->username){
            Auth::logout();
            $this->error = 'Usuario o contraseña incorrectos.';
            return;
        }

        //Si active es false, entonces el sistema saca al usuario y muestra error
        if (!$user->active) {
            Auth::logout();
            $this->error = 'Tu cuenta está desactivada.';
            return;
        }

        // Verifica si el usuario es administrador (usa metodo del modelo User), sino es gestor.
        if ($user->isAdmin()) {
            $this->redirect(route('admin.dashboard'));
        } else {
            $this->redirect(route('gestor.dashboard'));
        }
    }

    public function render()
    {
        return view('livewire.login')
            ->layout('layouts.loginl');
    }
}