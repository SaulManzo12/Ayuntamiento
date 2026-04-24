<div>
  <div class="admin-page-header">
    <h2>Secciones de {{ $user->username }}</h2>
    <a href="{{ route('admin.usuarios') }}" class="btn btn-secondary">← Volver</a>
  </div>

  <div class="admin-content">
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Secciones asignadas</span>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sección</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seccionesAsignadas as $asignada)
                <tr>
                    <td>
                        @if($asignada->menuItem->parent?->parent)
                            <span style="color:#718096;">
                                {{ $asignada->menuItem->parent->parent->label }} → {{ $asignada->menuItem->parent->label }} →
                            </span>
                            <strong style="color:#621132;">{{ $asignada->menuItem->label }}</strong>
                        @elseif($asignada->menuItem->parent)
                            <span style="color:#718096;">
                                {{ $asignada->menuItem->parent->label }} →
                            </span>
                            <strong style="color:#621132;">{{ $asignada->menuItem->label }}</strong>
                        @else
                            <strong style="color:#621132;">{{ $asignada->menuItem->label }}</strong>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <button class="btn btn-sm btn-danger"
                         wire:click="quitarSeccion({{ $asignada->id }})"
                         wire:confirm="¿Quitar esta sección?">
                         Quitar
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="text-align:center; padding:30px; color:#718096;">
                        No tiene secciones asignadas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-card" style="margin-top:24px;">
        <div class="admin-card-header">
            <span class="admin-card-title">Asignar nueva sección</span>
        </div>
        <div style="padding:20px 24px; display:flex; gap:16px; align-items:flex-end;">
            <div class="form-group" style="flex:1; margin:0">
                <label>Selecciona una sección</label>
                <select wire:model="menuItemId">
                    <option value="0">— Selecciona —</option>
                    @foreach($todasSecciones as $seccion)
                        <option value="{{ $seccion->id }}">
                            @if($seccion->parent?->parent)
                                {{ $seccion->parent->parent->label }} → {{ $seccion->parent->label }} → {{ $seccion->label }}
                            @elseif($seccion->parent)
                                {{ $seccion->parent->label }} → {{ $seccion->label }}
                            @else
                                {{ $seccion->label }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('menuItemId') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <button class="btn btn-primary" wire:click="asignarSeccion">Asignar</button>
        </div>
    </div>
  </div>
</div>