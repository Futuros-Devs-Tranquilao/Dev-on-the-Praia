<?php

namespace App\Http\Controllers;

// 1. Verifique se as importações estão corretas
use App\Models\Produto;
use Illuminate\Http\Request;
// 'Rule' não é necessário aqui, pois não temos um campo 'unique'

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
        // Garante que está retornando a view de produtos
        return view('produtos.create');
    }

    /**
     * CREATE (Salvar no banco)
     */
    public function store(Request $request)
    {
        // 1. Validação (ajuste as regras conforme precisar)
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string',
        ]);

        // 2. Cria o produto
        Produto::create($data);

        // 3. A CORREÇÃO: Redireciona para a lista com mensagem de sucesso
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * READ (Mostrar um item específico - Opcional)
     */
    public function show($id) // 2. Recebe o ID da rota
    {
        // 3. Busca o produto no banco. Se não achar, dá erro 404
        $produto = Produto::findOrFail($id);

        // 4. Retorna a view de detalhes, enviando o produto encontrado
        return view('produtos.show', compact('produto'));
    }

    /**
     * READ (Mostrar formulário de edição)
     * Este é o método que provavelmente estava faltando.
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
            'descricao' => 'nullable|string',
        ]);

        // 2. Atualiza o produto
        $produto->update($data);

        // 3. A CORREÇÃO: Redireciona para a lista com mensagem de sucesso
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * DELETE (Remover do banco)
     */
    public function destroy(Produto $produto)
    {
        try {
            
            // 1. Deleta o produto
            $produto->delete();
    
            // 2. A CORREÇÃO: Redireciona de volta para a lista com a mensagem de sucesso
            return redirect()->route('produtos.index')
                             ->with('success', 'Produto excluído com sucesso!');
                             
        } catch (\Exception $e) {
            return redirect()->route('produtos.index')
                             ->with('error', 'Erro ao excluir o produto.');
        }
    }

    
}