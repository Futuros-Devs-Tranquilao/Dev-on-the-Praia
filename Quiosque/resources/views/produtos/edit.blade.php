@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
    <h1 class="mb-3"><i class="bi bi-pencil-fill"></i> Editar Produto: {{ $produto->nome }}</h1>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="nome" class="form-label">Nome do Produto:</label>
                        <input type="text" 
                               class="form-control" 
                               id="nome" 
                               name="nome" 
                               value="{{ $produto->nome }}" 
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="preco" class="form-label">Preço (R$):</label>
                        <input type="number" 
                               class="form-control" 
                               id="preco" 
                               name="preco" 
                               step="0.01"
                               min="0"
                               value="{{ $produto->preco }}"
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição (Opcional):</label>
                    <textarea class="form-control" 
                              id="descricao" 
                              name="descricao" 
                              rows="3">{{ $produto->descricao }}</textarea>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-check-lg"></i> Atualizar Produto
                    </button>
                    
                    <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-lg"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
    
@endsection