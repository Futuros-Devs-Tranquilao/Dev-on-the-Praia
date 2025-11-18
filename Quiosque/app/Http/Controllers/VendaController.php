<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\User; // 🚀 1. IMPORTE O MODEL USER
use Exception;

class VendaController extends Controller
{
    /**
     * READ (Mostrar a página do PDV)
     */
    public function index()
    {
        $produtos = Produto::all();
        $clientes = Cliente::all();
        
        // 🚀 2. BUSQUE OS FUNCIONÁRIOS
        // Busca todos os usuários que SÃO 'funcionario' (e também ADMs/Dono,
        // pois eles também podem operar o caixa)
        $funcionarios = User::whereIn('role', ['funcionario', 'adm', 'dono'])->get();
        
        // 🚀 3. ENVIE OS FUNCIONÁRIOS PARA A VIEW
        return view('pdv.index', compact('produtos', 'clientes', 'funcionarios'));
    }


    /**
     * CREATE (API para Finalizar Venda)
     */
    public function store(Request $request)
    {
        // 🚀 4. VALIDE O NOVO CAMPO
        $dados = $request->validate([
            'total_venda'     => 'required|numeric|min:0',
            'forma_pagamento' => 'required|string',
            'valor_pago'      => 'nullable|numeric',
            'troco'           => 'nullable|numeric',
            'cliente_id'      => 'nullable|integer|exists:clientes,id',
            'user_id'         => 'required|integer|exists:users,id', // <-- NOVO
            
            'carrinho'          => 'required|array|min:1',
            'carrinho.*.id'       => 'required|integer|exists:produtos,id',
            'carrinho.*.quantidade' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // 🚀 5. SALVE O FUNCIONÁRIO NA VENDA
            $venda = Venda::create([
                'total_venda'     => $dados['total_venda'],
                'forma_pagamento' => $dados['forma_pagamento'],
                'valor_pago'      => $dados['valor_pago'],
                'troco'           => $dados['troco'],
                'cliente_id'      => $dados['cliente_id'],
                'user_id'         => $dados['user_id'], // <-- NOVO
            ]);

            // (O resto do código de 'store' continua igual...)
            
            foreach ($dados['carrinho'] as $item) {
                $produto = Produto::lockForUpdate()->findOrFail($item['id']);

                if ($produto->quant < $item['quantidade']) {
                    throw new Exception('Estoque insuficiente para o produto: ' . $produto->nome);
                }

                VendaItem::create([
                    'venda_id'       => $venda->id,
                    'produto_id'     => $produto->id,
                    'quantidade'     => $item['quantidade'],
                    'preco_unitario' => $produto->preco,
                ]);

                $produto->decrement('quant', $item['quantidade']);
            }

            DB::commit();

            return response()->json([
                'message' => 'Venda finalizada com sucesso!'
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao finalizar venda: ' . $e->getMessage()
            ], 500);
        }
    }
}