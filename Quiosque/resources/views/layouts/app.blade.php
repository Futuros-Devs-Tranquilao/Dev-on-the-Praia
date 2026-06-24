<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meu Quiosque')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cor-areia: #F4E8D1;
            --cor-mar: #00A8CC;
            --cor-mar-escuro: #007A9B;
            --cor-texto: #333;
        }
        body {
            background-color: var(--cor-areia);
            color: var(--cor-texto);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-quiosque {
            background-color: var(--cor-mar);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar-quiosque .navbar-brand,
        .navbar-quiosque .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .btn-primary {
            background-color: var(--cor-mar);
            border-color: var(--cor-mar);
        }
        .btn-primary:hover {
            background-color: var(--cor-mar-escuro);
            border-color: var(--cor-mar-escuro);
        }
        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-radius: 0.75rem;
        }
        .content-wrapper {
            flex-grow: 1;
        }
        .footer-quiosque {
            background-color: #333;
            color: var(--cor-areia);
            padding: 1rem 0;
            margin-top: auto;
        }
    </style>
    
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-quiosque">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"> <i class="bi bi-brightness-high-fill"></i>
                Quiosque Dev Of The Beach
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav ms-auto align-items-center">
    
    <li class="nav-item me-3">
        <a class="nav-link fw-bold" href="{{ route('pdv.index') }}" style="font-size: 1.1rem;">
            <i class="bi bi-cash-register-fill"></i> Caixa (PDV)
        </a>
    </li>
    <li class="nav-item me-3">
        <a class="nav-link" href="{{ route('chamados.create') }}">Abrir Chamado</a>
    </li>

    @auth
        <li class="nav-item">
            <a class="nav-link" href="{{ route('produtos.index') }}">
                <i class="bi bi-box-seam"></i> Produtos
            </a>
        </li>
        <li class="nav-item me-3">
            <a class="nav-link" href="{{ route('clientes.index') }}">
                <i class="bi bi-people-fill"></i> Clientes
            </a>
        </li>
        <li class="nav-item me-3">
            <a class="nav-link" href="{{ route('chamados.index') }}">Listar Chamados</a>
            </a>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                <span class="badge bg-light text-dark ms-1" style="font-size: 0.7rem;">
                    {{ strtoupper(Auth::user()->role) }}
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                
                @if(Auth::user()->role == 'dono')
                    <li>
                        <a class="dropdown-item text-warning" href="{{ route('usuarios.index') }}">
                            <i class="bi bi-shield-lock"></i> Gerenciar Equipe
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @endif

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </button>
                    </form>
                </li>
            </ul>
        </li>

    @else
        <li class="nav-item">
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm ms-3">
                <i class="bi bi-lock-fill"></i> Área ADM
            </a>
        </li>
    @endauth

</ul>
                </div>
        </div>
    </nav>

    <main class="container my-4 content-wrapper">
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @yield('content')
        
    </main>

    <footer class="footer-quiosque text-center">
        <div class="container">
            <span>&copy; {{ date('Y') }} Meu Quiosque. Todos os direitos reservados.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
