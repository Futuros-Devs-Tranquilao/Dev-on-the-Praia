@extends('layouts.app')

@section('title', 'Detalhes do Produto')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="bi bi-eye-fill"></i> Detalhes do Produto</h1>
        
        <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
            &larr; Voltar para a lista
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            
            <h3 class="card-title">{{ $produto->nome }}</h3>
            
            <h5 class="card-subtitle mb-3 text-muted">
                Preço: R$ {{ number_format($produto->preco, 2, ',', '.') }}
            </h5>
            
            <hr>

            <p class="card-text">
                <strong>Detalhes do Produto:</strong>
                
                <div style="white-space: pre-wrap; font-family: inherit;">{{ $produto->detalhes ?? 'Este produto não possui detalhes adicionais.' }}</div>
            </p>
            
            <hr>

            <p><strong>ID do Produto:</strong> {{ $produto->id }}</p>
            </div>
    </div>
    
@endsection