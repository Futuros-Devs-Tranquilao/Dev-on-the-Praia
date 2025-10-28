@extends('layouts.app')

@section('title', 'Cadastrar Cliente')

@section('content')
    <h1 class="mb-3"><i class="bi bi-plus-lg"></i> Cadastrar Novo Cliente</h1>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf <div class="row">
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome do Cliente:</label>
                        <input type="text" 
                               class="form-control" 
                               id="nome" 
                               name="nome" 
                               placeholder="Digite o nome completo"
                               value="{{ old('nome') }}" 
                               required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email (Opcional):</label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email"
                               placeholder="exemplo@email.com"
                               value="{{ old('email') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="telefone" class="form-label">Telefone (Opcional):</label>
                        <input type="text" 
                               class="form-control" 
                               id="telefone" 
                               name="telefone"
                               placeholder="(12) 99999-9999"
                               value="{{ old('telefone') }}">
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-check-lg"></i> Salvar Cliente
                    </button>
                    
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-lg"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
    
@endsection