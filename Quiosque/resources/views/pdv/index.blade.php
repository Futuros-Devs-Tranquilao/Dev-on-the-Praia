@extends('layouts.app')

@section('title', 'PDV - Ponto de Venda')

@push('styles')
<style>
    body {
        background-color: #f4f7f6;
    }
    .pdv-container {
        display: flex;
        height: calc(100vh - 80px);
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
        color: #007bff;
    }
    .produto-estoque {
        font-size: 0.9rem;
        color: #6c757d;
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
        flex-grow: 1;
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
        color: #28a745;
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
                <div class="col-md-6 mb-3">
                    <label for="cliente_id" class="form-label">Cliente (Opcional)</label>
                    <select id="cliente_id" class="form-select">
                        <option value="">Consumidor Final</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="user_id" class="form-label">Funcionário (Obrigatório)</label>
                    <select id="user_id" class="form-select" required>
                        <option value="" disabled selected>Selecione quem está vendendo...</option>
                        @foreach ($funcionarios as $funcionario)
                            <option value="{{ $funcionario->id }}">{{ $funcionario->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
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
    // 1. VARIÁVEIS GLOBAIS
    let carrinho = [];
    let totalVenda = 0;

    // 2. ADICIONAR AO CARRINHO
    function adicionarAoCarrinho(id, nome, preco, estoque) {
        const itemExistente = carrinho.find(item => item.id === id);

        if (itemExistente) {
            if (itemExistente.quantidade >= estoque) {
                alert('Estoque máximo atingido para este produto!');
                return;
            }
            itemExistente.quantidade++;
        } else {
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
        renderizarCarrinho();
    }

    // 3. RENDERIZAR O CARRINHO
    function renderizarCarrinho() {
        const listaCarrinho = document.getElementById('carrinho-lista');
        listaCarrinho.innerHTML = ''; 
        totalVenda = 0;

        if (carrinho.length === 0) {
            listaCarrinho.innerHTML = '<p class="text-center text-muted">Carrinho vazio</p>';
            document.getElementById('total-venda').innerText = '0,00';
            calcularTroco();
            return;
        }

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

        document.getElementById('total-venda').innerText = totalVenda.toFixed(2).replace('.', ',');
        calcularTroco();
    }

    // 4. CALCULAR TROCO
    function calcularTroco() {
        const valorPagoInput = document.getElementById('valor_pago');
        const spanTroco = document.getElementById('troco-calculado');
        
        const valorPago = parseFloat(valorPagoInput.value) || 0; 
        let troco = valorPago - totalVenda;
        
        if (troco < 0) troco = 0;
        
        spanTroco.innerText = troco.toFixed(2).replace('.', ',');
    }

    // 5. FINALIZAR VENDA
    async function finalizarVenda() {
        const btnFinalizar = document.getElementById('btn-finalizar');
        btnFinalizar.disabled = true;
        btnFinalizar.innerText = 'Processando...';

        const clienteId = document.getElementById('cliente_id').value;
        const funcionarioId = document.getElementById('user_id').value; // Pega o funcionário
        const formaPagamento = document.getElementById('forma_pagamento').value;
        const valorPago = parseFloat(document.getElementById('valor_pago').value) || 0;
        const troco = parseFloat(document.getElementById('troco-calculado').innerText.replace(',', '.')) || 0;

        // Validações
        if (carrinho.length === 0) {
            alert('O carrinho está vazio!');
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
            return;
        }

        if (!funcionarioId) {
            alert('Por favor, selecione qual funcionário está realizando a venda!');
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

        // Monta o JSON
        const dadosVenda = {
            total_venda: totalVenda,
            forma_pagamento: formaPagamento,
            valor_pago: valorPago,
            troco: troco,
            cliente_id: clienteId || null,
            user_id: funcionarioId, // Envia o ID do funcionário
            carrinho: carrinho,
            _token: '{{ csrf_token() }}'
        };

        // Envia para a API
        try {
            const response = await fetch('{{ route("vendas.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(dadosVenda)
            });

            const result = await response.json(); 

            if (response.ok) {
                alert(result.message);
                carrinho = [];
                location.reload(); 
            } else {
                alert(result.message); 
                btnFinalizar.disabled = false;
                btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
            }

        } catch (error) {
            console.error('Erro de rede:', error);
            alert('Erro de conexão. A venda não foi finalizada.');
            btnFinalizar.disabled = false;
            btnFinalizar.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
        }
    }
</script>
@endpush