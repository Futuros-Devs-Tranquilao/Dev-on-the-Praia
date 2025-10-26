@extends('layouts.app')

@section('title', 'Detalhes do Produto')

@section('content')
    <h1 class="mb-3"><i class="bi bi-eye-fill"></i> Detalhes do Produto</h1>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">{{ $produto->nome }}</h4>
        </div>
        <div class="card-body">
            
            <div class="mb-3">
                <strong>ID:</strong>
                <p class="text-muted">{{ $produto->id }}</p>
            </div>
            
            <div class="mb-3">
                <strong>Preço:</strong>
                <p class="fs-4 fw-bold text-success">R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
            </div>
            
            <div class="mb-3">
                <strong>Descrição:</strong>
                <p class="card-text bg-light p-3 rounded">{!! nl2br(e($produto->descricao)) !!}</p>
            </div>
            
            <hr>
            
            <div class="row">
                <div class="col-md-6">
                    <strong>Criado em:</strong>
                    <p class="text-muted">{{ $produto->created_at->format('d/m/Y \à\s H:i') }}</p>
                </div>
                <div class="col-md-6">
                    <strong>Última Atualização:</strong>
                    <p class="text-muted">{{ $produto->updated_at->format('d/m/Y \à\s H:i') }}</p>
                </div>
            </div>

        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar para a Lista
            </a>
            <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-fill"></i> Editar
            </a>
        </div>
    </div>
    
@endsection