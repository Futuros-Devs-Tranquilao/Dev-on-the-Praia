<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Lista todos os usuários.
     */
    public function index()
    {
        $users = User::all();
        return view('usuarios.index', compact('users'));
    }

    /**
     * Mostra o formulário para criar novo usuário.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Salva o novo usuário no banco.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:adm,funcionario', // Não deixamos criar outro 'dono' por aqui por segurança
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('usuarios.index')
                         ->with('success', 'Usuário cadastrado com sucesso!');
    }

    /**
     * Remove um usuário.
     */
    public function destroy($id)
    {
        // Impede que o usuário delete a si mesmo
        if (Auth::id() == $id) {
            return redirect()->route('usuarios.index')
                             ->with('error', 'Você não pode excluir sua própria conta!');
        }

        User::destroy($id);

        return redirect()->route('usuarios.index')
                         ->with('success', 'Usuário removido com sucesso!');
    }
}