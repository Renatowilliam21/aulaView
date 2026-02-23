<?php

use App\Http\Controllers\AulaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SobreNosController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PrincipalController::class,'principal'])->name('site.index');


Route::get('/aula', [AulaController::class, 'aula'])->name('aula');

Route::get('/aula2', [AulaController::class, 'aula2'])->name('aula2');


Route::get('/sobrenos', [SobreNosController::class, 'sobrenos'])->name('site.sobrenos');

Route::get('/contato/{nome?}/{profissao?}/{telefone?}/{email?}',
    [ContatoController::class, 'contato'])

    ->where([
    'nome' => '[A-Za-z]+',
    'profissao' => '[A-Za-z]+',
    'telefone' => '[0-9]+',
    'email' => '[A-Za-z0-9@\.\-_]+'
])

    ->name('site.contato');

Route::get('/login', [LoginController::class, 'index'])
     ->name('site.login');

Route::prefix('/app')->group(function(){


Route::get('/clientes', [ClienteController::class, 'index'])
     ->name('app.clientes');

Route::get('/fornecedores', [FornecedorController::class, 'index'])
     ->name('app.fornecedores');

Route::get('/produtos', [ProdutoController::class, 'index'])
     ->name('app.produtos');



     });











