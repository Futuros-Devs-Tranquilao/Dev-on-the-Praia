@extends('layouts.app')

@section('title', 'Detalhes do Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0"><i class="bi bi-person-lines-fill"></i> Detalhes do Cliente</h1>
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
        &larr; Voltar para a lista
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h4 class="card-title">{{ $cliente->nome }}</h4>
        <p class="card-text mb-1">
            <strong>Email:</strong> {{ $cliente->email ?? 'Não cadastrado' }}
        </p>
        <p class="card-text">
            <strong>Telefone:</strong> {{ $cliente->telefone ?? 'Não cadastrado' }}
        </p>
        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-fill"></i> Editar Cliente
        </a>
    </div>
</div>

<h2>Histórico de Vendas</h2>

@forelse ($cliente->vendas->sortByDesc('created_at') as $venda)
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <div>
                <strong>Venda ID:</strong> {{ $venda->id }}
            </div>
            <div>
                <strong>Data:</strong> {{ $venda->created_at->format('d/m/Y H:i') }}
            </div>
        </div>
        <div class="card-body">
            
            <table class="table table-sm table-borderless">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Qtd.</th>
                        <th>Preço Unit.</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($venda->items as $item)
                        <tr>
                            <td>{{ $item->produto->nome }}</td>
                            <td>{{ $item->quantidade }}x</td>
                            <td>R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                            <td class="text-end">R$ {{ number_format($item->preco_unitario * $item->quantidade, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <hr>

            <div class="row text-end">
                <div class="col-md-9">
                    <p class="mb-1"><strong>Forma de Pagamento:</strong> {{ $venda->forma_pagamento }}</p>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-0">Total da Venda: R$ {{ number_format($venda->total_venda, 2, ',', '.') }}</h5>
                </div>
            </div>

        </div>
    </div>

@empty
    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle-fill"></i> Este cliente ainda não realizou nenhuma compra.
    </div>
@endforelse

@endsection