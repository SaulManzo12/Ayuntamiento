<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Role;

class Usuarios extends Component
{
    //Propiedades del formulario para crear gestor
    public string $username='';
    public string $password='';
    public bool $mostrarModal=false; //Controla si el modal esta visible en vista
    public string $error=''; //Para manejar errores manuales


    public function crearGestor():void 
    {
        //Se valida que el username ingresado no este en la tabla users y q la contraseña sea de min. 8 caracteres, M, m, @ y Xnumero
        $this->validate([
            'username'=>'required|unique:users,username',
            'password'=>'required|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
        ],
        [
            //Mensajes personalizados en dado caso de fallo de requerimientos
            'username.unique'=>'Este nombre de usuario ya esta en uso',
            'username.required'=>'El nombre de usuario es requerido',
            'password.required'=>'La contraseña de usuario es requerida',
            'password.regex' => 'La contraseña debe tener al menos una mayúscula, una minúscula, un número y un símbolo.',
            'password.min'=>'La contraseña debe tener mínimo 8 caracteres',
        ]);

        //esta variable busca en la tabla Role el primer rol cuyo nombre sea "gestor". (solo hay admin y gestor)
        $gestorRole = Role::where('nombre', 'gestor')->first();

        //Crea un nuevo usuario en la BD con el rol de gestor
        User::create([
            'username'=>$this->username,
            'password'=>$this->password, //El hash esta en el modelo, antes de estar en la bd pasa por ahi
            'role_id'=>$gestorRole->id, //Le asigna el id del gestor (le asigna rol)
            'active'=>true, //Lo marca como activo (en funcion)
        ]);

        //Reseteo de campos (limpia y cierra el modal ya que estaba en false)
        $this->reset(['username', 'password', 'mostrarModal']);

    }

    //Función para activar o desactivar un usuario
    public function toggleActivo(int $userId): void
    {
        $user=User::find($userId); //Busca el id del usuario en la BD
        $user->update(['active'=> !$user->active]); //Cambia el estado del active al valor contrario: True -> False
    }

    public function eliminarGestor(int $userId): void
    {
       $user = User::find($userId);
    
       // Solo permite eliminar gestores, nunca admins
       if ($user && $user->role->nombre === 'gestor') {
        $user->delete();
       }
    }


    public function render()
    {
        return view('livewire.admin.usuarios', [
            'usuarios' => User::with('role')->orderBy('created_at', 'desc')->get(), //Enviando la variable "usuarios" a la vista para q muestre los usuarios desde el mas nuevo al mas antiguo (consulta) 
        ]);
    }
}