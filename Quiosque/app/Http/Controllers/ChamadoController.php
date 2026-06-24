<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    // 1. Função que LISTA os chamados
    public function index()
    {
        $chamados = Chamado::orderBy('created_at', 'desc')->get();
        return view('chamados.index', compact('chamados'));
    }

    // 2. Função que MOSTRA O FORMULÁRIO
    public function create()
    {
        return view('chamados.create');
    }

    // 3. Função que SALVA os dados no banco
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|min:5|max:100',
            'categoria' => 'required',
            'descricao' => 'required|min:10',
        ]);

        Chamado::create($request->all());

        return redirect()->route('chamados.index')
            ->with('success', 'Chamado aberto com sucesso!');
    }
}
