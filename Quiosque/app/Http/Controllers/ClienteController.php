<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Cliente;
use Illuminate\Http\Request;


class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', ['clientes' => $clientes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('clientes') 
            ],
            'telefone' => 'nullable|string|max:255',
        ]);
        Cliente::create($data);
        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente cadastrado com sucesso!');
    }

    /**
     * 🚀 CORREÇÃO AQUI 🚀
     * Mostra os detalhes de um cliente e seu histórico de vendas.
     */
    public function show(Cliente $cliente)
    {
        // 1. Carrega o histórico de vendas (vendas, itens e produtos)
        $cliente->load('vendas.items.produto');

        // 2. Retorna a VIEW (a página bonita) em vez do JSON
        return view('clientes.show', [
            'cliente' => $cliente
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', ['cliente' => $cliente]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('clientes')->ignore($cliente->id), 
            ],
            'telefone' => 'nullable|string|max:255',
        ]);
        $cliente->update($data);
        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
            return redirect()->route('clientes.index')
                             ->with('success', 'Cliente excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('clientes.index')
                             ->with('error', 'Erro ao excluir o cliente.');
        }
    }
}