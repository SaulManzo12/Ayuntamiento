<div class="portal-container" x-data="transparenciaPortal()" x-init="init()">

    {{-- ══════════════════════════════════════════
         SIDEBAR
    ══════════════════════════════════════════ --}}
    <aside class="sidebar" :class="{ 'open': mobileOpen }" id="sidebar">

        {{-- Breadcrumb móvil --}}
        <div class="mobile-breadcrumb">
            <button class="back-button" @click="goBack()">←</button>
            <span class="breadcrumb-text" x-text="mobileBreadcrumb"></span>
        </div>

        {{-- Logo --}}
        <div class="sidebar-header">
            <div class="logo-circle">T</div>
            <h1>Transparencia</h1>
        </div>

        {{-- Menú --}}
        <nav class="menu-section">

            {{-- Inicio --}}
            <div class="menu-item">
                <div class="menu-title"
                     :class="{ 'active-single': $wire.showWelcome }"
                     wire:click="loadWelcome"
                     @click="closeMobile()">
                    <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    </svg>
                    <span class="menu-label">Inicio</span>
                </div>
            </div>

            {{-- Ítems dinámicos desde BD --}}
            @foreach ($menuItems as $item)
                @if ($item->children->isEmpty())
                    {{-- Ítem hoja sin hijos --}}
                    <div class="menu-item">
                        <div class="menu-title"
                             :class="{ 'active-single': $wire.activeMenuId === {{ $item->id }} }"
                             wire:click="selectItem({{ $item->id }})"
                             @click="closeMobile()">
                            @if($item->icon)
                                @switch($item->icon)
                                    @case('wallet')
                                        <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                                        @break
                                    @case('bar-chart-3')
                                        <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 16h3"/><path d="M10 11h3"/><path d="M13 6h3"/><path d="M16 16V6"/></svg>
                                        @break
                                    @case('bar-chart-2')
                                        <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 11h3v9H7z"/><path d="M13 6h3v14h-3z"/></svg>
                                        @break
                                    @case('shield')
                                        <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                                        @break
                                    @case('file-text')
                                        <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                        @break
                                @endswitch
                            @endif
                            <span class="menu-label">{{ $item->label }}</span>
                        </div>
                    </div>
                @else
                    {{-- Ítem con submenú --}}
                    <div class="menu-item" :class="{ 'active': openDesktop.includes({{ $item->id }}) }">
                        <div class="menu-title"
                             @click="toggleDesktop({{ $item->id }}, '{{ $item->label }}')">
                            @if($item->icon)
                                    @switch($item->icon)
                                       @case('wallet')
                                           <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                                           @break
                                       @case('bar-chart-3')
                                           <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 16h3"/><path d="M10 11h3"/><path d="M13 6h3"/><path d="M16 16V6"/></svg>
                                           @break
                                       @case('bar-chart-2')
                                           <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 11h3v9H7z"/><path d="M13 6h3v14h-3z"/></svg>
                                           @break
                                       @case('shield')
                                           <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                                           @break
                                       @case('file-text')
                                           <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                           @break
                                    @endswitch
                            @endif
                            <span class="menu-label">{{ $item->label }}</span>
                            <span class="menu-arrow"
                                  :style="openDesktop.includes({{ $item->id }}) ? 'transform:rotate(90deg)' : ''">›</span>
                        </div>

                        <div class="submenu">
                            @foreach ($item->children as $child)
                                @if ($child->children->isEmpty())
                                    {{-- Enlace directo nivel 2 --}}
                                    <div class="sub-submenu-link"
                                         :class="{ 'active': $wire.activeMenuId === {{ $child->id }} }"
                                         wire:click="selectItem({{ $child->id }})"
                                         @click="closeMobile()">
                                        {{ $child->label }}
                                    </div>
                                @else
                                    {{-- Sub-sección con nivel 3 --}}
                                    <div class="submenu-item"
                                         :class="{ 'active': openDesktop.includes({{ $child->id }}) }">
                                        <div class="submenu-title"
                                             @click="toggleDesktop({{ $child->id }}, '{{ $child->label }}')">
                                            <span>{{ $child->label }}</span>
                                            <span class="menu-arrow"
                                                  :style="openDesktop.includes({{ $child->id }}) ? 'transform:rotate(90deg)' : ''">›</span>
                                        </div>
                                        <div class="sub-submenu">
                                            @foreach ($child->children as $leaf)
                                                <div class="sub-submenu-link"
                                                     :class="{ 'active': $wire.activeMenuId === {{ $leaf->id }} }"
                                                     wire:click="selectItem({{ $leaf->id }})"
                                                     @click="closeMobile()">
                                                    {{ $leaf->label }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

        </nav>
    </aside>

    {{-- ══════════════════════════════════════════
         CONTENIDO PRINCIPAL
    ══════════════════════════════════════════ --}}
    <main class="main-content">

        {{-- Header --}}
        <div class="page-header">
            <h1>{{ $headerTitle }}</h1>
        </div>

        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            @foreach ($breadcrumb as $index => $crumb)
                @if (! $loop->last)
                    <a href="#" wire:click.prevent="{{ $crumb['id'] ? 'selectItem(' . $crumb['id'] . ')' : 'loadWelcome()' }}">
                        {{ $crumb['label'] }}
                    </a>
                    <span class="separator">›</span>
                @else
                    <span class="current">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>

        {{-- Área de contenido --}}
        <div class="content-area">

            @if ($showWelcome)
                {{-- Pantalla de bienvenida --}}
                <div class="content-card welcome-card">
                    <div class="welcome-inner">
                        <div class="welcome-icon">
                            <i data-lucide="shield-check"></i>
                        </div>
                        <h2>Bienvenido al Portal de Transparencia</h2>
                        <p>Selecciona una sección del menú para consultar los documentos disponibles.</p>
                    </div>
                </div>
            @else
                {{-- Lista de documentos --}}
                <div class="page-intro">
                    <h1 class="page-title">{{ $pageTitle }}</h1>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Lista de Documentos</h2>
                    </div>

                    <table class="document-table">
                        <thead>
                            <tr>
                                <th>DESCRIPCIÓN</th>
                                <th class="col-download">DESCARGAR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($documents as $doc)
                                <tr>
                                    <td>{{ $doc['title'] }}</td>
                                    <td class="col-download">
                                        <a href="{{ $doc['url'] }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="download-link"
                                           download="{{ $doc['filename'] }}">
                                            <div class="pdf-icon">PDF</div>
                                            {{ $doc['filename'] }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="empty-state">
                                        No hay documentos disponibles en esta sección.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </main>

    {{-- ══════════════════════════════════════════
         MÓVIL: botón hamburguesa y overlay
    ══════════════════════════════════════════ --}}
    <button class="mobile-menu-btn" @click="toggleMobile()" x-text="mobileOpen ? '×' : '☰'"></button>
    <div class="mobile-overlay" :class="{ 'active': mobileOpen }" @click="closeMobile()"></div>

</div>

{{-- ══════════════════════════════════════════
     Alpine.js component
══════════════════════════════════════════ --}}
<script>
function transparenciaPortal() {
    return {
        mobileOpen: false,
        mobileBreadcrumb: 'Menú Principal',
        openDesktop: [],   // ids de menús abiertos en desktop
        navStack: [],      // pila para navegación móvil

        init() {
            // Inicializar desde Livewire
            this.openDesktop = [];
        },

        /* ── Desktop ── */
        toggleDesktop(id) {
        const idx = this.openDesktop.indexOf(id);
        if (idx > -1) {
           this.openDesktop.splice(idx, 1);
        } else {
         this.openDesktop.push(id);
         }
        },
        /* ── Móvil ── */
        toggleMobile() {
            this.mobileOpen = !this.mobileOpen;
            if (!this.mobileOpen) this.resetMobileNav();
        },

        closeMobile() {
            this.mobileOpen = false;
            this.resetMobileNav();
        },

        resetMobileNav() {
            this.navStack = [];
            this.mobileBreadcrumb = 'Menú Principal';
        },

        goBack() {
            if (this.navStack.length === 0) {
                this.closeMobile();
                return;
            }
            this.navStack.pop();
            this.mobileBreadcrumb = this.navStack.length
                ? this.navStack[this.navStack.length - 1]
                : 'Menú Principal';
        },
    };
}
</script>
