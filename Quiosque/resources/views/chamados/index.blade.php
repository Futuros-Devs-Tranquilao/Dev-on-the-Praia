@extends('layouts.app')

@section('content')
<h2 class="mb-4">Chamados Recentes</h2>

@if($chamados->isEmpty())
    <div class="alert alert-info">Nenhum chamado aberto.</div>
@else
    <div class="row">
        @foreach($chamados as $chamado)
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-start border-4 {{ $chamado->status == 'aberto' ? 'border-danger' : 'border-success' }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $chamado->titulo }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $chamado->categoria }}</h6>
                        <p class="card-text">{{ $chamado->descricao }}</p>
                    </div>
                    <div class="card-footer bg-white">
                        <small class="text-muted">Aberto em: {{ $chamado->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection