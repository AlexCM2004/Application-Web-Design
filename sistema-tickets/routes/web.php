<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketWebController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GerenteController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return match (auth()->user()->rol) {
            'admin'   => redirect()->route('admin.dashboard'),
            'gerente' => redirect()->route('gerente.dashboard'),
            default   => redirect()->route('usuario.dashboard'),
        };
    })->name('dashboard');

    Route::middleware(['rol:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('tickets', TicketWebController::class);
        

        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios.index');
        Route::get('/usuarios/{user}', [AdminController::class, 'verUsuario'])->name('usuarios.show');
        Route::patch('/usuarios/{user}/cambiar-rol', [AdminController::class, 'cambiarRol'])->name('usuarios.cambiar-rol');
        Route::delete('/usuarios/{user}', [AdminController::class, 'eliminarUsuario'])->name('usuarios.destroy');
    });

    Route::middleware(['rol:admin,gerente'])->prefix('gerente')->name('gerente.')->group(function () {
        Route::get('/dashboard', [GerenteController::class, 'dashboard'])->name('dashboard');
        Route::get('/reportes', [GerenteController::class, 'reportes'])->name('reportes');
        Route::get('/tickets', [GerenteController::class, 'verTodos'])->name('tickets.index');
        // ✅ Nueva ruta para cerrar ticket
        Route::patch('/tickets/{ticket}/close', [TicketWebController::class, 'close'])
            ->name('tickets.close');
    });

    Route::middleware(['rol:admin,gerente,usuario'])->prefix('tickets')->name('usuario.')->group(function () {
        Route::get('/dashboard', [UsuarioController::class, 'dashboard'])->name('dashboard');
        Route::get('/', [UsuarioController::class, 'index'])->name('tickets.index');
        Route::get('/crear', [UsuarioController::class, 'create'])->name('tickets.create');
        Route::post('/', [UsuarioController::class, 'store'])->name('tickets.store');
        Route::get('/{ticket}', [UsuarioController::class, 'show'])->name('tickets.show');
    });

    // Rutas de perfil (requeridas por el layout)
    Route::middleware(['auth'])->group(function () {
        Route::get('/profile', function () { return view('profile.edit'); })->name('profile.edit');
        Route::patch('/profile', function () { return back(); })->name('profile.update');
        Route::delete('/profile', function () { return back(); })->name('profile.destroy');
    });

    Route::middleware(['auth'])->group(function () {

    // ... rutas existentes de admin, gerente, usuario ...

    // ✅ Ruta close compartida para admin y gerente
    Route::patch('/tickets/{ticket}/close', [TicketWebController::class, 'close'])
        ->name('tickets.close')
        ->middleware('rol:admin,gerente');
    });
});