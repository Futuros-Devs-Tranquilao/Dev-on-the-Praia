<?php

namespace App\Http\Controllers;

use App\Models\Produto; // Importante para buscar os produtos
use Illuminate\Http\Request; // (Pode apagar esta linha se o VSCode disser que não está sendo usada)

class HomeController extends Controller
{
    /**
     * Mostra o dashboard principal.
     */
    public function index()
    {
        // Define o seu limite de estoque baixo
        $limiteEstoqueBaixo = 5;

        // Busca no banco todos os produtos com estoque <= ao limite
        $produtosBaixoEstoque = Produto::where('quant', '<=', $limiteEstoqueBaixo)
                                     ->orderBy('quant', 'asc') // Mostra os mais críticos primeiro
                                     ->get();

        // Retorna a view 'home.blade.php' e envia a variável com os produtos
        return view('home', [
            'produtosBaixoEstoque' => $produtosBaixoEstoque
        ]);
    }
}