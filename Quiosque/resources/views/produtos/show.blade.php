<div class="container"> <h2>Detalhes do Produto</h2>

    <div class="card">
        <div class="card-body">
            
            <h5 class="card-title">{{ $produto->nome }}</h5>
            
            <h6 class="card-subtitle mb-2 text-muted">
                Preço: R$ {{ number_format($produto->preco, 2, ',', '.') }}
            </h6>
            
            <p class="card-text">
                {{ $produto->descricao ?? 'Produto sem descrição.' }}
            </p>
            
            <p><strong>ID:</strong> {{ $produto->id }}</p>
            <p><strong>Estoque:</strong> {{ $produto->estoque ?? 0 }}</p>
            </div>
    </div>
    
    <a href="{{ route('produtos.index') }}" class="btn btn-primary mt-3">
        &larr; Voltar para a lista
    </a>

</div>