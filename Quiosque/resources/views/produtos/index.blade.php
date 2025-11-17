@extends('layouts.app')

@section('title', 'Gestão de Produtos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="bi bi-box-seam"></i> Gestão de Produtos</h1>
        
        <a href="{{ route('produtos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo Produto
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                
                <table class="table table-hover align-middle">
                    
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Estoque</th> <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        @foreach ($produtos as $produto)
                        <tr>
                            <td>{{ $produto->id }}</td>
                            <td>{{ $produto->nome }}</td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            
                            <td>{{ $produto->quant }}</td> <td class="text-center">
                                
                                <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-info btn-sm" title="Ver Detalhes">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>

                                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este produto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Excluir">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
@endsection