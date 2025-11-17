@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
    <h1 class="mb-3"><i class="bi bi-pencil-fill"></i> Editar Produto</h1>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
                @csrf
                @method('PUT') 

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nome" class="form-label">Nome do Produto:</label>
                        <input type="text" 
                               class="form-control" 
                               id="nome" 
                               name="nome" 
                               value="{{ old('nome', $produto->nome) }}" 
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="preco" class="form-label">Preço:</label>
                        <input type="number" 
                               step="0.01" 
                               class="form-control" 
                               id="preco" 
                               name="preco"
                               value="{{ old('preco', $produto->preco) }}"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="quant" class="form-label">Estoque (Quant):</label>
                        <input type="number" 
                               step="1" 
                               class="form-control" 
                               id="quant" 
                               name="quant"
                               value="{{ old('quant', $produto->quant) }}"
                               required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="detalhes" class="form-label">Detalhes (Opcional):</label>
                        <textarea class="form-control" 
                                  id="detalhes" 
                                  name="detalhes" 
                                  rows="4">{{ old('detalhes', $produto->detalhes) }}</textarea>
                    </div>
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