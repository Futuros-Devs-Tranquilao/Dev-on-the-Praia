@extends('layouts.app')

@section('title', 'PDV - Ponto de Venda')

@push('styles')
<style>
    body {
        background-color: #f4f7f6; /* Fundo levemente cinza */
    }
    .pdv-container {
        display: flex;
        height: calc(100vh - 80px); /* Altura total menos o header */
    }
    
    /* Coluna da Esquerda (Produtos) */
    .lista-produtos {
        flex-basis: 50%;
        overflow-y: auto;
        padding: 15px;
        border-right: 1px solid #ddd;
    }
    .produto-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border: 1px solid #eee;
        background: #fff;
        border-radius: 8px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .produto-item:hover {
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transform: translateY(-2px);
    }
    .produto-nome {
        font-weight: 600;
        font-size: 1.1rem;
    }
    .produto-preco {
        font-weight: 600;
        color: #007bff; /* Azul */
    }
    .produto-estoque {
        font-size: 0.9rem;
        color: #6c757d; /* Cinza */
    }
    
    /* Coluna da Direita (Carrinho/Venda) */
    .caixa-venda {
        flex-basis: 50%;
        display: flex;
        flex-direction: column;
        padding: 20px;
        background-color: #ffffff;
    }
    .carrinho-itens {
        flex-grow: 1; /* Ocupa o espaço disponível */
        overflow-y: auto;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
    }
    .carrinho-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
    }
    .carrinho-total {
        font-size: 2.5rem;
        font-weight: 700;
        color: #28a745; /* Verde */
        text-align: right;
        margin-top: 15px;
        margin-bottom: 20px;
    }
</style>
@endpush


@section('content')
<div class="pdv-container">

    <div class="lista-produtos">
        <h3><i class="bi bi-box-seam"></i> Produtos Disponíveis</h3>
        <hr>
        
        @foreach ($produtos as $produto)
            <div class="produto-item" 
                 onclick="adicionarAoCarrinho({{ $produto->id }}, {{ json_encode($produto->nome) }}, {{ $produto->preco }}, {{ $produto->quant }})">
                
                <div>
                    <div class="produto-nome">{{ $produto->nome }}</div>
                    <div class="produto-estoque">Estoque: {{ $produto->quant }}</div>
                </div>
                <div class="produto-preco">
                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="caixa-venda">
        
        <h3><i class="bi bi-cart3"></i> Carrinho</h3>
        
        <div id="carrinho-lista" class="carrinho-itens">
            <p class="text-center text-muted">Carrinho vazio</p>
        </div>

        <div class="carrinho-total">
            Total: R$ <span id="total-venda">0,00</span>
        </div>

        <div class="form-pagamento">
            
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="cliente_id" class="form-label">Cliente (Opcional)</label>
                    <select id="cliente_id" class="form-select">
                        <option value="">Consumidor Final</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="forma_pagamento" class="form-label">Forma de Pagamento</label>
                    <select id="forma_pagamento" class="form-select">
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="PIX">PIX</option>
                        <option value="Cartão">Cartão</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="valor_pago" class="form-label">Valor Pago</label>
                    <input type="number" step="0.01" class="form-control" id="valor_pago" placeholder="0,00" oninput="calcularTroco()">
                </div>
            </div>

            <h4 class="text-end">Troco: R$ <span id="troco-calculado">0,00</span></h4>
            
            <hr>

            <div class="d-grid">
                <button class="btn btn-success btn-lg" id="btn-finalizar" onclick="finalizarVenda()">
                    <i class="bi bi-check-lg"></i> Finalizar Venda
                </button>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
    // 1. VARIÁVEL GLOBAL
    // Array que vai guardar os produtos do carrinho
    let carrinho = [];
    let totalVenda = 0;


    // 2. ADICIONAR AO CARRINHO
    // Chamada quando um produto é clicado
    function adicionarAoCarrinho(id, nome, preco, estoque) {
        
        // Verifica se o item JÁ ESTÁ no carrinho
        const itemExistente = carrinho.find(item => item.id === id);

        if (itemExistente) {
            // Se já existe, só aumenta a quantidade
            
            // Verifica se tem estoque para adicionar mais um
            if (itemExistente.quantidade >= estoque) {
                alert('Estoque máximo atingido para este produto!');
                return;
            }
            itemExistente.quantidade++;
        
        } else {
            // Se não existe, adiciona o item no array
            
            // Verifica se tem pelo menos 1 no estoque
            if (estoque <= 0) {
                alert('Produto fora de estoque!');
                return;
            }
            carrinho.push({
                id: id,
                nome: nome,
                preco: preco,
                quantidade: 1
            });
        }
        
        // Atualiza a tela do carrinho
        renderizarCarrinho();
    }


    // 3. RENDERIZAR O CARRINHO
    // Atualiza o HTML da lista do carrinho e o total
    function renderizarCarrinho() {
        const listaCarrinho = document.getElementById('carrinho-lista');
        
        // Limpa o carrinho (para não duplicar)
        listaCarrinho.innerHTML = ''; 
        totalVenda = 0;

        if (carrinho.length === 0) {
            listaCarrinho.innerHTML = '<p class="text-center text-muted">Carrinho vazio</p>';
            document.getElementById('total-venda').innerText = '0,00';
            calcularTroco(); // Atualiza o troco para R$ 0,00
            return;
        }

        // Adiciona cada item do array 'carrinho' no HTML
        carrinho.forEach(item => {
            const subtotal = item.preco * item.quantidade;
            totalVenda += subtotal;

            const itemHTML = `
                <div class="carrinho-item">
                    <span>(${item.quantidade}x) ${item.nome}</span>
                    <span>R$ ${subtotal.toFixed(2).replace('.', ',')}</span>
                </div>
            `;
            listaCarrinho.innerHTML += itemHTML;
        });

        // Atualiza o Total
        document.getElementById('total-venda').innerText = totalVenda.toFixed(2).replace('.', ',');
        
        // Atualiza o troco
        calcularTroco();
    }


    // 4. CALCULAR TROCO
    // Chamada sempre que o "Valor Pago" muda
    function calcularTroco() {
        const valorPagoInput = document.getElementById('valor_pago');
        const spanTroco = document.getElementById('troco-calculado');
        
        // Pega o valor, ou usa 0 se estiver vazio
        const valorPago = parseFloat(valorPagoInput.value) || 0; 
        
        let troco = valorPago - totalVenda;
        
        // Não mostra troco negativo
        if (troco < 0) {
            troco = 0;
        }
        
        spanTroco.innerText = troco.toFixed(2).replace('.', ',');
    }


    // 5. FINALIZAR VENDA (A API)
    // Chamada pelo botão "Finalizar Venda"
    async function finalizarVenda() {
        
        // Trava o botão para evitar clique duplo
        const btnFinalizar = document.getElementById('btn-finalizar');
        btnFinalizar.disabled = true;
        btnFinalizar.innerText = 'Processando...';

        // Pega os dados do formulário de pagamento
        const clienteId = document.getElementById('cliente_id').value;
        const formaPagamento = document.getElementById('forma_pagamento').value;
        const valorPago = parseFloat(document.getElementById('valor_pago').value) || 0;
        const troco = parseFloat(document.getElementById('troco-calculado').innerText.replace(',', '.')) || 0;

        // Validação simples no front-end
        if (carrinho.length === 0) {
            alert('O carrinho está vazio!');
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
            return;
        }
        
        if (formaPagamento === 'Dinheiro' && valorPago < totalVenda) {
            alert('Valor pago é menor que o total da venda!');
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
            return;
        }


        // 1. Monta o "pacote" de dados (payload) para enviar à API
        const dadosVenda = {
            total_venda: totalVenda,
            forma_pagamento: formaPagamento,
            valor_pago: valorPago,
            troco: troco,
            cliente_id: clienteId || null, // Envia 'null' se "Consumidor Final"
            carrinho: carrinho,
            _token: '{{ csrf_token() }}' // Token de segurança do Laravel
        };

        // 2. Envia os dados para a API (Back-end)
        try {
            const response = await fetch('{{ route("vendas.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(dadosVenda)
            });

            // Pega a resposta da API (o JSON)
            const result = await response.json(); 

            // 3. Analisa a Resposta
            if (response.ok) {
                // SUCESSO (Código 201)
                alert(result.message); // "Venda finalizada com sucesso!"
                
                // Limpa tudo e recarrega a página
                carrinho = [];
                location.reload(); 
            
            } else {
                // ERRO (Código 500, ex: estoque insuficiente)
                // 'result.message' vem do 'catch' do seu Controller
                alert(result.message); 
                
                // Destrava o botão
                btnFinalizar.disabled = false;
                btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
            }

        } catch (error) {
            console.error('Erro de rede:', error);
            alert('Erro de conexão. A venda não foi finalizada.');
            // Destrava o botão
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
        }
    }

</script>
@endpush