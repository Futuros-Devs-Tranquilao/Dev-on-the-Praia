<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
    // 1. VALIDAÇÃO CORRIGIDA:
    $data = $request->validate([
        'nome' => 'required|string|max:255',
        
        // Agora é 'nullable' (opcional), 'email' (formato válido) e 'unique' (único no banco)
        'email' => 'nullable|email|max:255|unique:clientes', 
        
        // Agora é 'nullable' (opcional)
        'telefone' => 'nullable|string|max:255', 
    ]);

    // 2. CRIAÇÃO (Isso estava certo)
    $cliente = Cliente::create($data);

    // 3. RESPOSTA CORRIGIDA (Redirecionamento)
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

    public function update(Request $request, Cliente $cliente)
{
    // 1. VALIDAÇÃO:
    // É quase igual à validação do 'store', mas com uma
    // diferença importante na regra 'unique' do email.
    $data = $request->validate([
        'nome' => 'required|string|max:255',

        'email' => [
            'nullable', // Permite que o campo seja vazio
            'email',    // Deve ser um formato de e-mail válido
            'max:255',
            // AQUI ESTÁ A MUDANÇA:
            // Verifica se o email é único, IGNORANDO o ID do próprio
            // cliente que estamos editando (senão ele falha em si mesmo).
            Rule::unique('clientes')->ignore($cliente->id), 
        ],

        'telefone' => 'nullable|string|max:255',
    ]);

    // 2. ATUALIZAÇÃO:
    // Atualiza os dados do cliente no banco
    $cliente->update($data);

    // 3. REDIRECIONAMENTO: (A CORREÇÃO DO SEU PROBLEMA)
    // Redireciona de volta para a lista com a mensagem de sucesso
    return redirect()->route('clientes.index')
                     ->with('success', 'Cliente atualizado com sucesso!');
}

    public function edit(Cliente $cliente)
{
    // O Laravel encontra o cliente pelo ID (o "5" da URL) automaticamente.
    // Agora, nós retornamos a view de edição e passamos esse cliente para ela.
    return view('clientes.edit', ['cliente' => $cliente]);
}
    
    public function destroy(Cliente $cliente)
{
    // 1. Deleta o cliente do banco de dados
    // (O Laravel encontra o cliente pelo ID na URL automaticamente)
    try {

        $cliente->delete();

        // 2. Redireciona de volta para a lista com a mensagem de sucesso
        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente excluído com sucesso!');

    } catch (\Exception $e) {
        // Em caso de erro (ex: não pode excluir por causa de uma chave estrangeira)
        return redirect()->route('clientes.index')
                         ->with('error', 'Erro ao excluir o cliente.'); // Você pode usar 'error'
    }
    
}
}