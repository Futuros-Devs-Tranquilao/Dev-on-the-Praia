<?php

namespace App\Http\Controllers;

use App\Models\Produto; // 1. Importe o Model
use Illuminate\Http\Request; // 2. Importe o Request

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
    return view('produtos.create'); // <-- ESSA É A CORREÇÃO
}

    /**
     * CREATE (Salvar no banco)
     */
    public function store(Request $request)
    {
        // Validação (ajuste as regras conforme precisar)
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string',
        ]);

        // Cria o produto
        Produto::create($data);

        // Redireciona para a lista com mensagem de sucesso
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * READ (Mostrar um item específico - Opcional)
     * Nós não usamos este, mas o Route::resource cria ele.
     */
    /**
 * READ (Mostrar um item específico)
 */
public function show(Produto $produto)
{
    // O Laravel já encontra o produto pelo ID automaticamente.
    // Nós só precisamos retornar a view 'produtos.show' e passar o produto.
    return view('produtos.show', ['produto' => $produto]);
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
        // Validação
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string',
        ]);

        // Atualiza o produto
        $produto->update($data);

        // Redireciona para a lista com mensagem de sucesso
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
    
            // Redireciona de volta para a lista com a mensagem de sucesso
            return redirect()->route('produtos.index')
                             ->with('success', 'Produto excluído com sucesso!');
                             
        } catch (\Exception $e) {
            return redirect()->route('produtos.index')
                             ->with('error', 'Erro ao excluir o produto.');
        }
    }
}