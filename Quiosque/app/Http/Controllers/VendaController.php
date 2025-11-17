<?php

namespace App\Http\Controllers;

// 1. Importe tudo o que vamos usar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para a Transação
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Produto;
use App\Models\Cliente; // Para carregar os clientes no PDV
use Exception; // Para capturar erros

class VendaController extends Controller
{
    /**
     * READ (Mostrar a página do PDV - Passo 4)
     * * Carrega a view do PDV e envia todos os produtos
     * e clientes para ela.
     */
    public function index()
    {
        $produtos = Produto::all();
        $clientes = Cliente::all(); // Você já tem o CRUD de clientes
        
        return view('pdv.index', compact('produtos', 'clientes'));
    }


    /**
     * CREATE (API para Finalizar Venda)
     * * Recebe os dados do carrinho (via JavaScript),
     * salva a venda e dá baixa no estoque.
     */
    public function store(Request $request)
    {
        // 2. Validar os dados que o JavaScript vai enviar
        $dados = $request->validate([
            'total_venda'     => 'required|numeric|min:0',
            'forma_pagamento' => 'required|string',
            'valor_pago'      => 'nullable|numeric',
            'troco'           => 'nullable|numeric',
            'cliente_id'      => 'nullable|integer|exists:clientes,id',
            
            // Validação do Carrinho
            'carrinho'          => 'required|array|min:1',
            'carrinho.*.id'       => 'required|integer|exists:produtos,id',
            'carrinho.*.quantidade' => 'required|integer|min:1',
        ]);

        try {
            // 3. Iniciar uma Transação
            // Isso garante que ou tudo dá certo, ou tudo é desfeito.
            DB::beginTransaction();

            // 4. Criar a Venda na tabela 'vendas'
            $venda = Venda::create([
                'total_venda'     => $dados['total_venda'],
                'forma_pagamento' => $dados['forma_pagamento'],
                'valor_pago'      => $dados['valor_pago'],
                'troco'           => $dados['troco'],
                'cliente_id'      => $dados['cliente_id'],
            ]);

            // 5. Loop para salvar os itens e dar baixa no estoque
            foreach ($dados['carrinho'] as $item) {
                
                // Pega o produto do banco DE NOVO.
                // Usamos lockForUpdate() para "trancar" o produto e evitar
                // que duas pessoas comprem o último item ao mesmo tempo.
                $produto = Produto::lockForUpdate()->findOrFail($item['id']);

                // 6. VERIFICAR ESTOQUE
                // (Usando a coluna 'quant' do seu Model)
                if ($produto->quant < $item['quantidade']) {
                    // Se não tiver estoque, cancela tudo
                    throw new Exception('Estoque insuficiente para o produto: ' . $produto->nome);
                }

                // 7. Salvar o item na tabela 'venda_itens'
                VendaItem::create([
                    'venda_id'       => $venda->id,
                    'produto_id'     => $produto->id,
                    'quantidade'     => $item['quantidade'],
                    'preco_unitario' => $produto->preco, // Salva o preço daquele momento
                ]);

                // 8. *** A BAIXA NO ESTOQUE ***
                // Subtrai a quantidade vendida da coluna 'quant'
                $produto->decrement('quant', $item['quantidade']);
            }

            // 9. Se tudo deu certo até aqui, confirma as mudanças no banco
            DB::commit();

            // 10. Retorna uma resposta de Sucesso (para o JavaScript)
            return response()->json([
                'message' => 'Venda finalizada com sucesso!'
            ], 201); // 201 = "Created"

        } catch (Exception $e) {
            
            // 11. Se qualquer coisa deu errado (ex: estoque insuficiente),
            // desfaz todas as operações (a venda, os itens, a baixa)
            DB::rollBack();

            // 12. Retorna uma resposta de Erro (para o JavaScript)
            return response()->json([
                'message' => 'Erro ao finalizar venda: ' . $e->getMessage()
            ], 500); // 500 = "Internal Server Error"
        }
    }
}