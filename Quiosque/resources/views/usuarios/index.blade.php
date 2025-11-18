@extends('layouts.app')

@section('title', 'Gerenciar Equipe')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-shield-lock-fill"></i> Gerenciar Equipe</h1>
        <a href="{{ route('usuarios.create') }}" class="btn btn-dark">
            <i class="bi bi-person-plus-fill"></i> Novo Usuário
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Função (Role)</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 'dono')
                                <span class="badge bg-dark">DONO</span>
                            @elseif($user->role == 'adm')
                                <span class="badge bg-primary">ADM</span>
                            @else
                                <span class="badge bg-secondary">FUNCIONÁRIO</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($user->id !== Auth::id()) <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja remover este usuário?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Excluir">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">(Você)</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection