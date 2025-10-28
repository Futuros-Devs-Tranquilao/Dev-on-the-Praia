<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{/**
 * Display a listing of the resource.
 */
    public function index()
{
    // 1. Busca todos os clientes do banco de dados
    $clientes = Cliente::all();

    // 2. Retorna o arquivo de view e envia a variável $clientes para ele
    return view('clientes.index', ['clientes' => $clientes]);
}
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'telefone' => 'required|string|max:255'
        ]);

        $cliente = Cliente::create($data);
        return response()->json($cliente, 201);
    }

    public function create()
    {
        // Este método apenas retorna o arquivo de view do formulário
        return view('clientes.create');
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'telefone' => 'required|string|max:255'
        ]);

        $cliente->update($data);
        return response()->json($cliente);
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return response()->json(['message' => 'Cliente deletado com sucesso']);
    }
}