<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('venda_itens', function (Blueprint $table) {
        $table->id();

        // Chave estrangeira para a Venda
        // onDelete('cascade') = Se a Venda #1 for deletada, 
        // todos os itens dessa venda são deletados juntos.
        $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');

        // Chave estrangeira para o Produto
        // onDelete('restrict') = O sistema NÃO DEIXARÁ apagar um produto
        // se ele já esteve em alguma venda. Isso protege seu histórico.
        $table->foreignId('produto_id')->constrained('produtos')->onDelete('restrict');

        $table->integer('quantidade'); // Quantos daquele produto (ex: 3 Cocas)

        // Preço histórico: Salva o preço do produto NO MOMENTO da venda.
        // (Importante: se o preço do produto mudar amanhã, o histórico da venda não muda)
        $table->decimal('preco_unitario', 10, 2);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venda_items');
    }
};
