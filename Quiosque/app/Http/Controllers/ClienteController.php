<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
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
    // 1. Validação (com a regra 'unique' para o email)
    $data = $request->validate([
        'nome' => 'required|string|max:255',
        'email' => [
            'nullable',
            'email',
            'max:255',
            // Verifica se o email já existe na tabela 'clientes'
            Rule::unique('clientes') 
        ],
        'telefone' => 'nullable|string|max:255',
    ]);

    // 2. Criação (Isso já estava funcionando)
    Cliente::create($data);

    // 3. A CORREÇÃO: Redirecionar de volta para a lista com a "mensagem bonitinha"
    return redirect()->route('clientes.index')
                     ->with('success', 'Cliente cadastrado com sucesso!');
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

    /**
     * Update the specified resource in storage.
     * (Atualiza o cliente no banco)
     */
    public function update(Request $request, Cliente $cliente)
    {
        // 1. VALIDAÇÃO:
        // Quase igual ao 'store', mas a regra 'unique' precisa
        // ignorar o próprio cliente que estamos editando.
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => [
                'nullable', // Permite que o campo seja vazio
                'email',    // Deve ser um formato de e-mail válido
                'max:255',
                // Ignora o ID do cliente atual ($cliente->id) na verificação
                Rule::unique('clientes')->ignore($cliente->id), 
            ],
            'telefone' => 'nullable|string|max:255',
        ]);

        // 2. ATUALIZAÇÃO:
        $cliente->update($data);

        // 3. A CORREÇÃO: Redireciona para a lista com a mensagem de sucesso
        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     * (Exclui o cliente do banco)
     */
    public function destroy(Cliente $cliente)
    {
        try {
            
            // 1. Deleta o cliente
            $cliente->delete();
    
            // 2. A CORREÇÃO: Redireciona para a lista com a mensagem de sucesso
            return redirect()->route('clientes.index')
                             ->with('success', 'Cliente excluído com sucesso!');
                             
        } catch (\Exception $e) {
            // Em caso de erro (ex: não pode excluir por causa de uma chave estrangeira)
            return redirect()->route('clientes.index')
                             ->with('error', 'Erro ao excluir o cliente.');
        }
    }

    // ... (dentro da classe ClienteController)

/**
 * Show the form for editing the specified resource.
 * (Mostra o formulário para editar o cliente)
 */
public function edit(Cliente $cliente)
{
    // O Laravel encontra o cliente pelo ID (o "2" da URL) automaticamente.
    // Agora, nós retornamos a view de edição e passamos esse cliente para ela.
    return view('clientes.edit', ['cliente' => $cliente]);
}

// ... (deixe os outros métodos store, destroy, etc., onde estão)
}