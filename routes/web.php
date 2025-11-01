<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VistaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return "HOLA";
});

//Ruta para mostrar una vista
//1. Crear el archivo vista vista.blade.php

Route::view('/ruta-vista', 'vista');

//Esta es una ruta para enviar parametros por medio de la ruta
//Route::view('/ruta-vista', 'vista', ['nombreSistema'=>'Sistema de Inventario']);

Route::view('/ruta-vista', 'vista', ['nombreSistema'=>'Sistema de Inventario', 'nombreUsuario'=>'Omar']);

//Esta es una ruta que llama a una vista por medio de controladores
Route::get('/ruta-controlador', [VistaController::class, 'index']);

//Ruta para recibir parametros en la url
use Illuminate\Http\Request;
Route::get('/nueva-vista', function(Request $request){
    return "Hola " .$request->get('variable');
});

//Ruta para recibir parametros en la url, pero por medio del controlador
Route::get('/ruta-controlador/{id}', [VistaController::class, 'recibirParametros'] );

//Ruta para recibir parametros en la url por medio del controlador a la vista
//Route::resource('vista/{id}', VistaController::class) ;


// Grupo de rutas
Route::prefix('ruta')->group(function(){
    Route::get('/vista', [VistaController::class, 'index'])-> name('vista.index');
    Route::get('/vista/create', [VistaController::class, 'create'])-> name('vista.create');
    Route::get('/vista/show', [VistaController::class, 'show'])-> name('vista.show');
    Route::get('/vista/edit', [VistaController::class, 'edit'])-> name('vista.edit');
    Route::get('/vista/destroy', [VistaController::class, 'destroy'])-> name('vista.destroy');

});


// Route::resource('rutanueva/vista', VistaController::class);