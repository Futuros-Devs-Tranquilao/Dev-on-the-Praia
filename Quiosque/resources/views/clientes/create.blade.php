@extends('layouts.app')

@section('title', 'Cadastrar Cliente')

@section('content')
    <h1 class="mb-3"><i class="bi bi-plus-lg"></i> Cadastrar Novo Cliente</h1>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf
                <div class="row">
                    
                    <div class="col-12 mb-3">
                        <label for="nome" class="form-label">Nome do Cliente:</label>
                        <input type="text" 
                               class="form-control" 
                               id="nome" 
                               name="nome" 
                               placeholder="Digite o nome completo"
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
                               placeholder="exemplo@email.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="telefone" class="form-label">Telefone (Opcional):</label>
                        <input type="text" 
                               class="form-control" 
                               id="telefone" 
                               name="telefone"
                               placeholder="(12) 99999-9999">
                    </div>

                </div>
                
                <hr>
                
                <div class