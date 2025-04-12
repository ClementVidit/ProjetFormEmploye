<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});
Route::get('/ajouterEmploye', function () {
    return view('vues/formEmploye');
});
Route::get('/ajouterEquipe', function (){
    return view('vues/formEquipe');
});
Route::post('/postEmploye', 'App\Http\Controllers\EmployeController@postAjouterEmploye');

Route::get('/listerEmploye', 'App\Http\Controllers\EmployeController@listerEmployes');

Route::get('/modifierEmploye/{id}', 'App\Http\Controllers\EmployeController@modifier');

Route::post('/postmodifierEmploye/{id}', 'App\Http\Controllers\EmployeController@postmodifier');

Route::get('/listerEquipe', 'App\Http\Controllers\EquipeController@listerEquipe');

Route::post('/postEquipe', 'App\Http\Controllers\EquipeController@postAjouterUneEquipe');

Route::get('/modifierEquipe/{id}', 'App\Http\Controllers\EquipeController@modifier');

Route::post('/postmodifierEquipe/{id}', 'App\Http\Controllers\EquipeController@postmodifier');
