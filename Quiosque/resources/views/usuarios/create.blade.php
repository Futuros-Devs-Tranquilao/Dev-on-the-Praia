@extends('layouts.app')

@section('title', 'Novo Usuário')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Cadastrar Novo Membro da Equipe</div>
            <div class="card-body">
                
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha Provisória</label>
                        <input type="text" name="password" class="form-control" required placeholder="Ex: 12345678">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Função</label>
                        <select name="role" class="form-select" required>
                            <option value="" disabled selected>Selecione...</option>
                            <option value="adm">Administrador (Acesso total ao sistema)</option>
                            <option value="funcionario">Funcionário (Apenas PDV/Caixa)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Cadastrar Usuário</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection