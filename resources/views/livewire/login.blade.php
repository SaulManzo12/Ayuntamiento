<div class="login-wrapper">
    <div class="login-card">

        <div class="login-header">
            <div class="login-logo">T</div>
            <h1>Portal de Transparencia</h1>
            <p>Acceso para administradores y gestores</p>
        </div>

        <div class="login-body">

            <!--Muestra errores enviados desde el back-->
            @if($error)
                <div class="login-error">
                    {{ $error }}
                </div>
            @endif

            <div class="form-group">
                <label>Usuario</label>
                <input
                    type="text"
                    wire:model="username"
                    placeholder="Ingresa tu usuario"
                    autocomplete="username"
                />
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input
                    type="password"
                    wire:model="password"
                    placeholder="Ingresa tu contraseña"
                    autocomplete="current-password"
                    wire:keydown.enter="login"
                />
            </div>

            <!-- Se ejecuta el back login y desactiva el boton mientras carga-->
            <button wire:click="login" wire:loading.attr="disabled" class="login-btn">
                <span wire:loading.remove>Ingresar</span>
                <span wire:loading>Verificando...</span>
            </button>

        </div>

        <div class="login-footer">
            <a href="{{ route('transparencia') }}">← Volver al portal público</a>
        </div>

    </div>
</div>