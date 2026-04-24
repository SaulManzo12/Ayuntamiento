<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Login;
use App\Livewire\TransparenciaPortal;

// Portal público
Route::get('/', TransparenciaPortal::class)->name('transparencia');

// Login
Route::get('/login', Login::class)->name('login');
Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('login');
})->name('logout');

// Panel Admin
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/usuarios', fn() => view('admin.usuarios'))->name('admin.usuarios');
    Route::get('/menu', fn() => view('admin.menu'))->name('admin.menu');
    Route::get('/documentos', fn() => view('admin.documentos'))->name('admin.documentos');

    // Secciones de gestor
Route::get('/usuarios/{user}/secciones', function(\App\Models\User $user) {
    return view('admin.usuario-secciones', compact('user'));
});

    Route::post('/menu', function(\Illuminate\Http\Request $request) {
        $request->validate(['label' => 'required']);
        \App\Models\MenuItem::create([
            'name'      => \Illuminate\Support\Str::slug($request->label),
            'label'     => $request->label,
            'icon'      => $request->icon ?: null,
            'parent_id' => $request->parent_id ?: null,
            'order'     => $request->order ?? 1,
            'active'    => true,
        ]);
        return redirect()->route('admin.menu')->with('success', 'Sección creada correctamente.');
    });

    Route::patch('/menu/{menuItem}', function(\Illuminate\Http\Request $request, \App\Models\MenuItem $menuItem) {
        $menuItem->update([
            'label' => $request->label,
            'order' => $request->order ?? $menuItem->order,
        ]);
        return redirect()->route('admin.menu')->with('success', 'Sección actualizada correctamente.');
    });

    Route::delete('/menu/{menuItem}', function(\App\Models\MenuItem $menuItem) {
        $menuItem->delete();
        return redirect()->route('admin.menu')->with('success', 'Sección eliminada correctamente.');
    });

    Route::post('/documentos', function(\Illuminate\Http\Request $request) {
        $request->validate([
            'title'   => 'required',
            'archivo' => 'required|file|mimes:pdf|max:20480',
        ]);
        $archivo = $request->file('archivo');
        $filename = $archivo->getClientOriginalName();
        $path = $archivo->storeAs('documentos', $filename, 'public');
        \App\Models\Document::create([
            'title'        => $request->title,
            'filename'     => $filename,
            'file_path'    => $path,
            'menu_item_id' => $request->seccion,
            'uploaded_by'  => auth()->id(),
            'order'        => $request->order ?? 1,
            'active'       => true,
        ]);
        return redirect("/admin/documentos?seccion={$request->seccion}")->with('success', 'Documento subido correctamente.');
    });

    Route::patch('/documentos/{document}', function(\Illuminate\Http\Request $request, \App\Models\Document $document) {
        $document->update(['title' => $request->title]);
        return redirect("/admin/documentos?seccion={$request->seccion}")->with('success', 'Documento actualizado.');
    });

    Route::delete('/documentos/{document}', function(\App\Models\Document $document) {
        $seccion = $document->menu_item_id;
        \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect("/admin/documentos?seccion={$seccion}")->with('success', 'Documento eliminado.');
    });
});

// Panel Gestor
Route::middleware(['auth'])->prefix('gestor')->group(function () {

    Route::get('/dashboard', fn() => view('gestor.dashboard'))->name('gestor.dashboard');
    Route::get('/documentos', fn() => view('gestor.documentos'))->name('gestor.documentos');

    Route::post('/documentos', function(\Illuminate\Http\Request $request) {
        $request->validate([
            'title'   => 'required',
            'archivo' => 'required|file|mimes:pdf|max:20480',
        ]);
        $archivo = $request->file('archivo');
        $filename = $archivo->getClientOriginalName();
        $path = $archivo->storeAs('documentos', $filename, 'public');
        \App\Models\Document::create([
            'title'        => $request->title,
            'filename'     => $filename,
            'file_path'    => $path,
            'menu_item_id' => $request->seccion,
            'uploaded_by'  => auth()->id(),
            'order'        => $request->order ?? 1,
            'active'       => true,
        ]);
        return redirect("/gestor/documentos?seccion={$request->seccion}")->with('success', 'Documento subido correctamente.');
    });

    Route::patch('/documentos/{document}', function(\Illuminate\Http\Request $request, \App\Models\Document $document) {
        $document->update(['title' => $request->title]);
        return redirect("/gestor/documentos?seccion={$request->seccion}")->with('success', 'Documento actualizado.');
    });

    Route::delete('/documentos/{document}', function(\App\Models\Document $document) {
        $seccion = $document->menu_item_id;
        \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect("/gestor/documentos?seccion={$seccion}")->with('success', 'Documento eliminado.');
    });
});