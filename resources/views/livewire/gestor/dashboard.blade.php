@extends('layouts.gestor')

@section('content')
<div class="admin-page-header">
    <h2>Mis Secciones</h2>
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
                    <th>Documentos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($secciones as $seccion)
                <tr>
                    <td>
                       @if($seccion->menuItem->parent?->parent)
                        <span style="color:#718096;">
                            {{ $seccion->menuItem->parent->parent->label }} → {{ $seccion->menuItem->parent->label }} →
                        </span>
                        <strong style="color:#621132;">{{ $seccion->menuItem->label }}</strong>
                       @elseif($seccion->menuItem->parent)
                        <span style="color:#718096;">
                            {{ $seccion->menuItem->parent->label }} →
                        </span>
                        <strong style="color:#621132;">{{ $seccion->menuItem->label }}</strong>
                       @else
                        <strong style="color:#621132;">{{ $seccion->menuItem->label }}</strong>
                       @endif
                    </td>
                    <td>{{ $seccion->menuItem->documents->count() }}</td>
                    <td>
                        <a href="/gestor/documentos?seccion={{ $seccion->menu_item_id }}" class="btn btn-sm btn-primary">
                            Ver documentos
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align:center; padding:40px; color:#718096;">
                        No tienes secciones asignadas aún.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection