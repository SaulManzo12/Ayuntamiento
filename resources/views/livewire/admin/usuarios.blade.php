<div x-data="{ mostrarModal: false }">
    <div class="admin-page-header">
        <h2>Usuarios</h2>
        <button class="btn btn-primary" @click="mostrarModal = true">
        + Crear Gestor
        </button>
    </div>

    <div class="admin-content">
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->username }}</td>
                        <td>{{ $usuario->role->nombre }}</td>
                        <td>
                            @if($usuario->active)
                                <span class="badge badge-active">Activo</span>
                            @else
                                <span class="badge badge-inactive">Inactivo</span>
                            @endif
                        </td>
                        <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($usuario->role->nombre === 'gestor')
                                <button class="btn btn-sm {{ $usuario->active ? 'btn-danger' : 'btn-success' }}"
                                    wire:click="toggleActivo({{ $usuario->id }})">
                                    {{ $usuario->active ? 'Desactivar' : 'Activar' }}
                                </button>
                                <a href="/admin/usuarios/{{ $usuario->id }}/secciones"
                                   class="btn btn-sm btn-secondary">
                                    Secciones
                                </a>
                                <button class="btn btn-sm btn-danger"
                                    wire:click="eliminarGestor({{ $usuario->id }})"
                                    wire:confirm="¿Eliminar al gestor {{ $usuario->username }}? Esta acción no se puede deshacer.">
                                    Eliminar
                                </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Crear Gestor --}}
  <div class="modal-overlay" x-show="mostrarModal" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h3>Crear Gestor</h3>
            <button class="modal-close" @click="mostrarModal = false">×</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" wire:model="username" placeholder="Nombre de usuario"/>
                @error('username') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" wire:model="password" placeholder="Mínimo 8 caracteres"/>
                @error('password') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" @click="mostrarModal = false">Cancelar</button>
            <button class="btn btn-primary" wire:click="crearGestor">Crear</button>
        </div>
    </div>
  </div>
</div>