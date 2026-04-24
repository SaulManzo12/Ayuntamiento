@extends('layouts.admin') <!--Usa plantilla de admin-->

@section('content') <!--Contenido que ira en yield('content')-->
<div class="admin-page-header">
    <h2>Dashboard</h2>
</div>

<div class="admin-content">
    <div class="admin-stats">
        <div class="admin-stat">
            <span class="admin-stat-value">{{ $totalUsuarios }}</span> <!--totalUsuarios viene del back-->
            <span class="admin-stat-label">Usuarios</span> <!--Título de la tarj.-->
        </div>
        <div class="admin-stat">
            <span class="admin-stat-value">{{ $totalGestores }}</span>
            <span class="admin-stat-label">Gestores</span>
        </div>
        <div class="admin-stat">
            <span class="admin-stat-value">{{ $totalSecciones }}</span>
            <span class="admin-stat-label">Secciones</span>
        </div>
        <div class="admin-stat">
            <span class="admin-stat-value">{{ $totalDocumentos }}</span>
            <span class="admin-stat-label">Documentos</span>
        </div>
    </div>
</div>
@endsection