<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * READ (Listar todos)
     */
    public function index()
    {
        $produtos = Produto::all();
        return view('produtos.index', ['produtos' => $produtos]);
    }

    /**
     * READ (Mostrar formulário de criação)
     */
    public function create()
    {
        return view('produtos.create');
    }

    /**
     * CREATE (Salvar no banco)
     */
    public function store(Request $request)
    {
        // 1. Validação
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'quant' => 'required|integer|min:0', // <-- ADICIONADO AQUI
            'detalhes' => 'nullable|string',
        ]);

        // 2. Cria o produto (agora $data inclui 'quant')
        Produto::create($data);

        // 3. Redireciona
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * READ (Mostrar um item específico)
     */
    public function show($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.show', compact('produto'));
    }

    /**
     * READ (Mostrar formulário de edição)
     */
    public function edit(Produto $produto)
    {
        return view('produtos.edit', ['produto' => $produto]);
    }

    /**
     * UPDATE (Atualizar no banco)
     */
    public function update(Request $request, Produto $produto)
    {
        // 1. Validação
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'quant' => 'required|integer|min:0', // <-- ADICIONADO AQUI
            'detalhes' => 'nullable|string',
        ]);

        // 2. Atualiza o produto (agora $data inclui 'quant')
        $produto->update($data);

        // 3. Redireciona
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * DELETE (Remover do banco)
     */
    public function destroy(Produto $produto)
    {
        try {
            $produto->delete();
            return redirect()->route('produtos.index')
                             ->with('success', 'Produto excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('produtos.index')
                             ->with('error', 'Erro ao excluir o produto.');
        }
    }
}