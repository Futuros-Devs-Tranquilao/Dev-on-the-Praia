<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        return response()->json(Produto::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'quant' => 'required|integer|min:0',
            'quantDesejada' => 'required|integer|min:0'
        ]);

        $produto = Produto::create($data);
        return response()->json($produto, 201);
    }

    public function show(Produto $produto)
    {
        return response()->json($produto);
    }

    public function update(Request $request, Produto $produto)
    {
        $data = $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'quant' => 'sometimes|required|integer|min:0',
            'quantDesejada' => 'sometimes|required|integer|min:0'
        ]);

        $produto->update($data);
        return response()->json($produto);
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();
        return response()->json(['message' => 'Produto deletado com sucesso']);
    }
}