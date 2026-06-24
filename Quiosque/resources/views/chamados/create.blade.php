@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Abrir Novo Chamado</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('chamados.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título do Problema</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select">
                    <option value="Impressoras">Impressoras</option>
                    <option value="Rede/Internet">Rede/Internet</option>
                    <option value="Computador">Computador</option>
                    <option value="Software">Software</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">Abrir Chamado</button>
        </form>
    </div>
</div>
@endsection