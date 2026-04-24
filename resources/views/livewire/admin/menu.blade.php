@extends('layouts.admin')

@section('content')
<div class="admin-page-header">
    <h2>Menú</h2>
    <button class="btn btn-primary" onclick="abrirModalCrear()">
        + Nueva Sección
</button>
</div>

<div class="admin-content">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Sección</th>
                <th style="width:180px; text-align:center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($secciones as $seccion)
            <tr>
                <td>
                    @if($seccion->nivel === 0)
                        <strong style="color:#2d3748;">{{ $seccion->label }}</strong>
                    @elseif($seccion->nivel === 1)
                        <span style="padding-left:24px; display:block;">{{ $seccion->label }}</span>
                    @else
                        <span style="padding-left:48px; display:block; color:#718096;">{{ $seccion->label }}</span>
                    @endif
                </td>
                <td style="text-align:center;">
                    <button class="btn btn-sm btn-secondary"
                        onclick="editarSeccion({{ $seccion->id }}, '{{ $seccion->label }}', {{ $seccion->order }})">
                        Editar
                    </button>
                    <form method="POST" action="/admin/menu/{{ $seccion->id }}" style="display:inline"
                        onsubmit="return confirm('¿Eliminar esta sección y todo su contenido?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modal Crear --}}
<div id="modal-crear" class="modal-overlay" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h3>Nueva Sección</h3>
            <button class="modal-close" onclick="document.getElementById('modal-crear').style.display='none'">×</button>
        </div>
        <form method="POST" action="/admin/menu" class="seccion-form">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="label" required placeholder="Nombre de la sección"/>
                </div>
                <div class="form-group">
                    <label>Sección padre (opcional)</label>
                    <select name="parent_id" id="select-padre">
                        <option value="">— Ninguno (nivel raíz) —</option>
                        @foreach($secciones as $s)
                           @if($s->nivel < 2)
                            <option value="{{ $s->id }}">
                              @if($s->parent)
                                {{ $s->parent->label }} → {{ $s->label }}
                              @else
                                {{ $s->label }}
                              @endif
                            </option>
                           @endif
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="order" id="input-order" value="1" min="1"/>
                    <span class="form-error" id="hint-order" style="color:#718096; font-size:12px;"></span>
                </div>
                <div class="form-group">
                    <label>Ícono (solo nivel raíz)</label>
                    <select name="icon">
                        <option value="">— Sin ícono —</option>
                        <option value="wallet">Cartera</option>
                        <option value="bar-chart-3">Gráfica</option>
                        <option value="bar-chart-2">Gráfica 2</option>
                        <option value="shield">Escudo</option>
                        <option value="file-text">Documento</option>
                        <option value="users">Usuarios</option>
                        <option value="clipboard-list">Lista</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-crear').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Editar --}}
<div id="modal-editar" class="modal-overlay" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h3>Editar Sección</h3>
            <button class="modal-close" onclick="document.getElementById('modal-editar').style.display='none'">×</button>
        </div>
        <form method="POST" id="form-editar" action="">
            @csrf
            @method('PATCH')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="label" id="editar-label" required/>
                </div>
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="order" id="editar-order" min="1"/>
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
    // Secciones pasadas desde PHP para calcular órdenes
    const secciones = @json($secciones);

    function abrirModalCrear() {
    const selectPadre = document.getElementById('select-padre');
    const selectIcono = document.querySelector('select[name="icon"]');
    const grupoIcono = selectIcono.closest('.form-group');

    if (selectPadre.value !== '') {
        // Tiene padre seleccionado: deshabilitar ícono
        selectIcono.disabled = true;
        selectIcono.value = '';
        grupoIcono.style.opacity = '0.4';
    } else {
        // Es raíz: habilitar ícono y calcular orden
        const raices = secciones.filter(s => s.parent_id === null);
        const maxOrden = raices.length > 0 ? Math.max(...raices.map(s => s.order)) : 0;

        document.getElementById('input-order').value = maxOrden + 1;
        document.getElementById('hint-order').textContent =
            'Hay ' + raices.length + ' secciones raíz. Orden sugerido: ' + (maxOrden + 1);

        selectIcono.disabled = false;
        grupoIcono.style.opacity = '1';
    }

    document.getElementById('modal-crear').style.display = 'flex';
}

    document.getElementById('select-padre').addEventListener('change', function () {
        const parentId = this.value;
        const selectIcono = document.querySelector('select[name="icon"]');
        const grupoIcono = selectIcono.closest('.form-group');

        if (!parentId) {
            // Es raíz: calcular orden de raíces y habilitar ícono
            const raices = secciones.filter(s => s.parent_id === null);
            const maxOrden = raices.length > 0 ? Math.max(...raices.map(s => s.order)) : 0;

            document.getElementById('input-order').value = maxOrden + 1;
            document.getElementById('hint-order').textContent =
                'Hay ' + raices.length + ' secciones raíz. Orden sugerido: ' + (maxOrden + 1);

            // Habilitar ícono
            selectIcono.disabled = false;
            grupoIcono.style.opacity = '1';

        } else {
            // Tiene padre: calcular hermanos y deshabilitar ícono
            const hermanos = secciones.filter(s => String(s.parent_id) === String(parentId));
            const maxOrden = hermanos.length > 0 ? Math.max(...hermanos.map(s => s.order)) : 0;

            document.getElementById('input-order').value = maxOrden + 1;
            document.getElementById('hint-order').textContent =
                'Hay ' + hermanos.length + ' secciones en este nivel. Orden sugerido: ' + (maxOrden + 1);

            // Deshabilitar ícono
            selectIcono.disabled = true;
            selectIcono.value = '';
            grupoIcono.style.opacity = '0.4';
        }
    });

    function editarSeccion(id, label, order) {
        document.getElementById('editar-label').value = label;
        document.getElementById('editar-order').value = order;
        document.getElementById('form-editar').action = '/admin/menu/' + id;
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