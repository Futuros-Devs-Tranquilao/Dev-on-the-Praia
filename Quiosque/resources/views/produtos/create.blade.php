@extends('layouts.app')

@section('title', 'Cadastrar Produto')

@section('content')
    <h1 class="mb-3"><i class="bi bi-plus-lg"></i> Cadastrar Novo Produto</h1>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('produtos.store') }}" method="POST">
                @csrf 
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nome" class="form-label">Nome do Produto:</label>
                        <input type="text" 
                               class="form-control" 
                               id="nome" 
                               name="nome" 
                               placeholder="Digite o nome do produto"
                               value="{{ old('nome') }}" 
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="preco" class="form-label">Preço:</label>
                        <input type="number" 
                               step="0.01" 
                               class="form-control" 
                               id="preco" 
                               name="preco"
                               placeholder="0,00"
                               value="{{ old('preco') }}"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="quant" class="form-label">Estoque (Quant):</label>
                        <input type="number" 
                               step="1" 
                               class="form-control" 
                               id="quant" 
                               name="quant"
                               placeholder="0"
                               value="{{ old('quant', 0) }}"
                               required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="detalhes" class="form-label">Detalhes (Opcional):</label>
                        <textarea class="form-control" 
                                  id="detalhes" 
                                  name="detalhes" 
                                  rows="4" 
                                  placeholder="Escreva aqui os detalhes...">{{ old('detalhes') }}</textarea>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-check-lg"></i> Salvar Produto
                    </button>
                    <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-lg"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
    
@endsection