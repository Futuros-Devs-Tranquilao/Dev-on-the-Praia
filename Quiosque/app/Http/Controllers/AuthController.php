<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // (Este 'use' já estava, mas é essencial)

class AuthController extends Controller
{
    // 🚀 ================================== 🚀
    // ||    MÉTODOS DE REGISTRO NOVOS     ||
    // 🚀 ================================== 🚀

    /**
     * 1. Mostra o formulário de registro.
     * (Acionado pela rota GET /register)
     */
    public function createRegister()
    {
        return view('auth.register');
    }

    /**
     * 2. Salva o novo usuário (Dono/ADM) no banco.
     * (Acionado pela rota POST /register)
     */
    public function storeRegister(Request $request)
    {
        // Validação
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:dono,adm,funcionario', // Garante que a role é válida
        ]);

        // Cria o usuário
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Criptografa a senha
            'role' => $request->role, // Salva a 'role'
        ]);

        // Faz o login do usuário recém-criado
        Auth::login($user);

        // Redireciona para o dashboard
        return redirect(route('home'));
    }


    // --- LOGIN (Para ADM/Dono) ---
    // (O resto do seu código ... createLogin, storeLogin, logout ... )

    /**
     * 1. Mostra o formulário de login.
     * (Acionado pela rota GET /login)
     */
    public function createLogin()
    {
        // Apenas retorna a view do formulário de login
        // Vamos criar este arquivo em resources/views/auth/login.blade.php
        return view('auth.login');
    }

    /**
     * 2. Processa a tentativa de login.
     * (Acionado pela rota POST /login)
     */
    public function storeLogin(Request $request)
    {
        // Valida os dados (email e senha são obrigatórios)
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Tenta fazer o login
        if (Auth::attempt($credentials)) {
            // Sucesso! Regenera a sessão por segurança.
            $request->session()->regenerate();
            
            // Redireciona o ADM/Dono para o Dashboard (home)
            return redirect()->intended(route('home'));
        }

        // Falhou! Volta para o formulário de login com uma mensagem de erro.
        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }

    // --- LOGOUT (Para ADM/Dono) ---

    /**
     * 3. Processa o logout.
     * (Acionado pela rota POST /logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalida a sessão por segurança
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redireciona o usuário para a página inicial (pública)
        return redirect('/');
    }
}