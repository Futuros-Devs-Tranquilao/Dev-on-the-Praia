@extends('layouts.app')

@section('title', 'Dashboard - Quiosque')

@push('styles')
<style>
    /* Estilo para os cartões do dashboard */
    .dashboard-card {
        transition: all 0.2s ease;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        text-decoration: none;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.08);
    }
    .dashboard-card .card-body {
        padding: 2rem;
    }
    .dashboard-card .card-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
    }
</style>
@endpush

@section('content')

@if ($produtosBaixoEstoque->isNotEmpty())
    <div class="alert alert-danger p-4" role="alert">
        <h4 class="alert-heading"><i class="bi bi-exclamation-triangle-fill"></i> Alerta de Estoque Baixo!</h4>
        <p>Os seguintes produtos estão acabando ou já acabaram. Reponha o estoque o mais rápido possível:</p>
        <hr>
        <ul>
            @foreach ($produtosBaixoEstoque as $produto)
                <li>
                    <strong>{{ $produto->nome }}</strong> - 
                    (Estoque atual: <strong>{{ $produto->quant }}</strong>)
                </li>
            @endforeach
        </ul>
    </div>
@endif


<h1 class="display-5 mt-4 mb-4">Bem-vindo ao seu Quiosque!</h1>
<div class="row g-4">
    
    <div class="col-md-4">
        <a href="{{ route('pdv.index') }}" class="dashboard-card card text-center text-success border-success border-2">
            <div class="card-body">
                <i class="bi bi-cash-register-fill card-icon"></i>
                <h4 class="card-title">Abrir Caixa (PDV)</h4>
                <p class="card-text">Iniciar uma nova venda no Ponto de Venda.</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('produtos.index') }}" class="dashboard-card card text-center">
            <div class="card-body text-primary">
                <i class="bi bi-box-seam card-icon"></i>
                <h4 class="card-title">Gerenciar Produtos</h4>
                <p class="card-text">Verificar estoque, alterar preços e cadastrar itens.</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('clientes.index') }}" class="dashboard-card card text-center">
            <div class="card-body text-info">
                <i class="bi bi-people-fill card-icon"></i>
                <h4 class="card-title">Gerenciar Clientes</h4>
                <p class="card-text">Cadastrar novos clientes e consultar o histórico.</p>
            </div>
        </a>
    </div>
</div>

<hr class="my-5"> <div class="text-center">
    <p>Percebeu algum problema técnico ou precisa de ferramentas?</p>
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#notificacaoModal">
        <i class="bi bi-tools"></i> Notificar Necessidade ou Problema
    </button>
</div>


<div class="modal fade" id="notificacaoModal" tabindex="-1" aria-labelledby="notificacaoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="notificacaoModalLabel">Enviar Notificação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="assuntoSelect" class="form-label">Assunto da Solicitação</label>
                        <select class="form-select" id="assuntoSelect" required>
                            <option selected disabled value="">Selecione...</option>
                            <option value="problema">Relatar Problema Técnico/Estrutural</option>
                            <option value="solicitacao">Solicitar Ferramentas/Itens</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="comentarioTextarea" class="form-label">Detalhes (Comentário)</label>
                        <textarea class="form-control" id="comentarioTextarea" rows="3" placeholder="Descreva sua necessidade ou o problema..."></textarea>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary">Enviar Solicitação</button>
            </div>

        </div>
    </div>
</div>

@endsection