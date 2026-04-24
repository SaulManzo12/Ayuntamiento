@extends('layouts.gestor')

@section('content')
<div class="admin-page-header">
    <h2>Documentos</h2>
</div>

<div class="admin-content">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Selector de sección --}}
    <div class="admin-card" style="margin-bottom: 24px; padding: 20px 24px;">
        <form method="GET" action="/gestor/documentos">
            <div class="form-group" style="margin:0">
                <label>Selecciona una de tus secciones</label>
                <select name="seccion" onchange="this.form.submit()">
                    <option value="">— Selecciona una sección —</option>
                    @foreach($secciones as $seccion)
                        <option value="{{ $seccion->menu_item_id }}" {{ request('seccion') == $seccion->menu_item_id ? 'selected' : '' }}>
                            @if($seccion->menuItem->parent?->parent)
                                {{ $seccion->menuItem->parent->parent->label }} → {{ $seccion->menuItem->parent->label }} → {{ $seccion->menuItem->label }}
                            @elseif($seccion->menuItem->parent)
                                {{ $seccion->menuItem->parent->label }} → {{ $seccion->menuItem->label }}
                            @else
                                {{ $seccion->menuItem->label }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if(request('seccion'))
        <div style="display:flex; justify-content:flex-end; margin-bottom:16px;">
            <button class="btn btn-primary" onclick="document.getElementById('modal-subir').style.display='flex'">
                + Subir Documento
            </button>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <span class="admin-card-title">{{ $seccionActual->label ?? '' }}</span>
                <span style="font-size:13px; color:#718096;">{{ count($documentos) }} documentos</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Archivo</th>
                        <th>Subido</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documentos as $doc)
                    <tr>
                        <td>{{ $doc->title }}</td>
                        <td>
                            <a href="{{ $doc->url }}" target="_blank" style="color:#621132; font-size:13px;">
                                {{ $doc->filename }}
                            </a>
                        </td>
                        <td style="font-size:13px; color:#718096;">
                            {{ $doc->created_at->format('d/m/Y') }}
                        </td>
                        <td>
                            <button class="btn btn-sm btn-secondary"
                                onclick="editarDoc({{ $doc->id }}, '{{ $doc->title }}')">
                                Editar
                            </button>
                            <form method="POST" action="/gestor/documentos/{{ $doc->id }}" style="display:inline"
                                onsubmit="return confirm('¿Eliminar este documento?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:40px; color:#718096;">
                            No hay documentos en esta sección.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Subir --}}
<div id="modal-subir" class="modal-overlay" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h3>Subir Documento</h3>
            <button class="modal-close" onclick="document.getElementById('modal-subir').style.display='none'">×</button>
        </div>
        <form method="POST" action="/gestor/documentos" enctype="multipart/form-data" id="form-subir-gestor">
            @csrf
            <input type="hidden" name="seccion" value="{{ request('seccion') }}">
            <div class="modal-body">
                <div class="form-group">
                    <label>Título del documento</label>
                    <input type="text" name="title" required placeholder="Ej: Estado de Situación Financiera"/>
                </div>
                <div class="form-group">
                    <label>Archivo PDF</label>
                    <input type="file" name="archivo" accept=".pdf" required/>
                </div>
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="order" value="{{ count($documentos ?? []) + 1 }}" min="1"/>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-subir').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="btn-subir-gestor">Subir</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Editar --}}
<div id="modal-editar" class="modal-overlay" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h3>Editar Documento</h3>
            <button class="modal-close" onclick="document.getElementById('modal-editar').style.display='none'">×</button>
        </div>
        <form method="POST" id="form-editar-doc" action="">
            @csrf
            @method('PATCH')
            <input type="hidden" name="seccion" value="{{ request('seccion') }}">
            <div class="modal-body">
                <div class="form-group">
                    <label>Título del documento</label>
                    <input type="text" name="title" id="editar-title" required/>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-editar').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('form-subir-gestor').addEventListener('submit', function() {
    const btn = document.getElementById('btn-subir-gestor');
    btn.disabled = true;
    btn.textContent = 'Subiendo...';
});

function editarDoc(id, title) {
    document.getElementById('editar-title').value = title;
    document.getElementById('form-editar-doc').action = '/gestor/documentos/' + id;
    document.getElementById('modal-editar').style.display = 'flex';
}
</script>

<script>
function editarDoc(id, title) {
    document.getElementById('editar-title').value = title;
    document.getElementById('form-editar-doc').action = '/gestor/documentos/' + id;
    document.getElementById('modal-editar').style.display = 'flex';
}
</script>

<style>
.alert-success {
    background: #dcfce7;
    color: #16a34a;
    padding: 12px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}
</style>
@endsection