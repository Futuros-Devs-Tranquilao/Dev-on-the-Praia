<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Rota Principal (Padrão) - localhost:8000
|--------------------------------------------------------------------------
|
| Esta é a rota raiz. Ela continuará renderizando o componente 'welcome'
| que veio com a instalação do seu projeto.
|
*/
Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| SUA NOVA ROTA - localhost:8000/notificacoes
|--------------------------------------------------------------------------
|
| Esta é a rota para a sua nova página de notificações.
| Ela vai renderizar um componente Inertia chamado 'Notificacoes'.
|
*/
Route::get('/notificacoes', function () {
    return Inertia::render('Notificacoes'); // O nome do seu novo componente
})->name('notificacoes'); // Boa prática dar um nome para a rota


/*
|--------------------------------------------------------------------------
| Rotas que Exigem Autenticação
|--------------------------------------------------------------------------
|
| O dashboard só pode ser acessado por usuários logados.
|
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Arquivos de rotas adicionais
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';