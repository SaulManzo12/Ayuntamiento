<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Gestor</title>
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <div class="admin-wrapper">
        <input type="checkbox" id="menu-toggle" class="menu-toggle">

            <label for="menu-toggle" class="hamburguesa-icon">
                <span></span>
                <span></span>
                <span></span>
            </label>

        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-logo">T</div>
                <div>
                    <h1>Panel Gestor</h1>
                    <span>{{ auth()->user()->username }}</span> <!--Mostrar usuario-->
                </div>
            </div>
            <nav class="admin-navegacion">
<!--Ruta que lleva a dashboard con clase active -->
                <a href="{{ route('gestor.dashboard') }}"
                   class="admin-nav-vistas {{ request()->routeIs('gestor.dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    Mis Secciones
                </a>
<!--Ruta que lleva a documentos con clase active-->
                <a href="{{ route('gestor.documentos') }}"
                   class="admin-nav-vistas {{ request()->routeIs('gestor.documentos') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                    Documentos
                </a>
            </nav>
            <div class="admin-sidebar-footer">
<!--Ruta que lleva a la pagina de transparencia-->
                <a href="{{ route('transparencia') }}" class="admin-nav-vistas">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    Ver Portal
                </a>
<!--Al cerrar sesion, la ruta los saca de sesion-->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-nav-vistas logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>
        <main class="admin-main">
            @yield('content')
        </main>
    </div>
    @livewireScripts
</body>
</html>