<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChamadoController;

Route::get('/', function () {
    return redirect()->route('chamados.create');
});


/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS (Modo Quiosque)
|--------------------------------------------------------------------------
| Acessíveis a qualquer funcionário sem login.
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pdv', [VendaController::class, 'index'])->name('pdv.index');
Route::post('/finalizar-venda', [VendaController::class, 'store'])->name('vendas.store');


/*
|--------------------------------------------------------------------------
| ROTAS DE AUTENTICAÇÃO (Visitantes)
|--------------------------------------------------------------------------
| Para quem NÃO está logado.
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('login', [AuthController::class, 'storeLogin']);
    
    // Rota de Registro Temporária (Ative se precisar criar outro dono)
    // Route::get('register', [AuthController::class, 'createRegister'])->name('register.create');
    // Route::post('register', [AuthController::class, 'storeRegister'])->name('register.store');
});


/*
|--------------------------------------------------------------------------
| ROTAS DE USUÁRIOS LOGADOS (Qualquer Função)
|--------------------------------------------------------------------------
| Aqui entram as rotas que qualquer um (Funcionário, ADM, Dono) pode acessar
| desde que esteja logado.
*/
Route::middleware(['auth'])->group(function () {
    
    // 🚀 CORREÇÃO: O Logout agora está aqui! 🚀
    // Agora o funcionário consegue sair.
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/abrir-chamado', [ChamadoController::class, 'create'])->name('chamados.create');
    Route::post('/abrir-chamado', [ChamadoController::class, 'store'])->name('chamados.store');
});


/*
|--------------------------------------------------------------------------
| PAINEL ADMINISTRATIVO (Apenas ADM e Dono)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:adm,dono'])->group(function () {
    // Gestão de Produtos e Clientes
    Route::resource('produtos', ProdutoController::class);
    Route::resource('clientes', ClienteController::class);
    Route::get('/chamados', [ChamadoController::class, 'index'])->name('chamados.index');
});


/*
|--------------------------------------------------------------------------
| PAINEL DO DONO (Gerenciar Equipe)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dono'])->group(function () {
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');
});
