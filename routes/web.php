<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComercianteController;
use App\Http\Controllers\CategoriaPuestoController;
use App\Http\Controllers\PuestoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagoController;


Route::get('/', function () {
    return view('welcome');
});
// Rutas del módulo Comerciantes
Route::get('/comerciantes', [ComercianteController::class, 'index']);
Route::get('/comerciantes/create', [ComercianteController::class, 'create']);
Route::post('/comerciantes', [ComercianteController::class, 'store']);
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/comerciantes/{id}/edit', [ComercianteController::class, 'edit']);
Route::put('/comerciantes/{id}', [ComercianteController::class, 'update']);

Route::get('/categorias-puestos', [CategoriaPuestoController::class, 'index'])->name('categorias_puestos.index');
Route::get('/categorias-puestos/create', [CategoriaPuestoController::class, 'create'])->name('categorias_puestos.create');
Route::post('/categorias-puestos', [CategoriaPuestoController::class, 'store'])->name('categorias_puestos.store');
Route::get('/categorias-puestos/{id}/edit', [CategoriaPuestoController::class, 'edit'])->name('categorias_puestos.edit');
Route::put('/categorias-puestos/{id}', [CategoriaPuestoController::class, 'update'])->name('categorias_puestos.update');



Route::get('/puestos', [PuestoController::class, 'index'])->name('puestos.index');
Route::get('/puestos/create', [PuestoController::class, 'create'])->name('puestos.create');
Route::post('/puestos', [PuestoController::class, 'store'])->name('puestos.store');


Route::get('/puestos/{id}/asignar', [PuestoController::class, 'asignarForm'])->name('puestos.asignar.form');
Route::post('/puestos/{id}/asignar', [PuestoController::class, 'asignar'])->name('puestos.asignar');

Route::get('/puestos/{id}/historial', [PuestoController::class, 'historial'])->name('puestos.historial');

Route::post('/puestos/{id}/liberar', [PuestoController::class, 'liberar'])->name('puestos.liberar');
Route::post('/puestos/{id}/clausurar', [PuestoController::class, 'clausurar'])->name('puestos.clausurar');

Route::post('/puestos/{id}/reabrir', [PuestoController::class, 'reabrir'])->name('puestos.reabrir');

Route::get('/puestos/{id}/editar', [PuestoController::class, 'edit'])->name('puestos.edit');
Route::put('/puestos/{id}', [PuestoController::class, 'update'])->name('puestos.update');

// loging
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

});
Route::middleware(['auth', 'role:ADMIN'])->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::resource('comerciantes', ComercianteController::class);

    Route::resource('puestos', PuestoController::class);
});




Route::middleware(['auth', 'role:ADMIN,CAJERO'])->group(function () {
    Route::get('/pagos', fn() => view('pagos.index'));
});


/////


///// generar boleta 


Route::middleware(['auth', 'role:ADMIN,CAJERO'])->group(function () {

    Route::get('/pagos', [PagoController::class, 'index'])
        ->name('pagos.index');

    Route::get('/pagos/create', [PagoController::class, 'create'])
        ->name('pagos.create');

    Route::post('/pagos', [PagoController::class, 'store'])
        ->name('pagos.store');

    Route::get('/pagos/kardex/{comerciante}', [PagoController::class, 'kardex'])
        ->name('pagos.kardex');

    Route::get('/pagos/boleta/{pago}', [PagoController::class, 'boleta'])
        ->name('pagos.boleta');
});



/// rutas cajero


Route::middleware(['auth', 'role:ADMIN,CAJERO'])->group(function () {
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/create', [PagoController::class, 'create']);
    Route::post('/pagos', [PagoController::class, 'store']);
    Route::get('/pagos/boleta/{id}', [PagoController::class, 'boleta'])
        ->name('pagos.boleta');
});

//// reportes 

Route::middleware(['auth', 'role:ADMIN,CAJERO'])->group(function () {

    Route::get('/reportes/pagos', [PagoController::class, 'reportePagos'])
        ->name('reportes.pagos');

    Route::get('/reportes/morosos', [PagoController::class, 'reporteMorosos'])
        ->name('reportes.morosos');
});


/// dashboard 
    use App\Http\Controllers\DashboardController;

        Route::middleware(['auth', 'role:ADMIN'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        });



