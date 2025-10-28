<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::get('/notificacoes', function () {
    return Inertia::render('Notificacoes'); // O nome do seu novo componente
})->name('notificacoes'); // Boa prática dar um nome para a rota

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ROTAS DO CRUD (PRODUTOS E CLIENTES)
|--------------------------------------------------------------------------
|
| Estas duas linhas criam TODAS as 7 rotas necessárias (index, create, 
| store, edit, update, show, destroy) tanto para Produtos quanto 
| para Clientes, já com os nomes corretos (ex: 'produtos.index' 
| e 'clientes.index').
|
*/
Route::resource('produtos', ProdutoController::class);
Route::resource('clientes', ClienteController::class);
// FIM DO BLOCO A SER ADICIONADO

Route::get('/teste', function () {
    return "Laravel tá rodando de boa!";
}); 


// routes/web.php


// Esta única linha cria a rota 'produtos.show' e todas as outras.
Route::resource('produtos', ProdutoController::class);

// Se não quiser usar o resource, você pode definir apenas a rota 'show':
// Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produtos.show');

// Arquivos de rotas adicionais
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';