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
    Schema::create('vendas', function (Blueprint $table) {
        $table->id(); // ID único da Venda (ex: Venda #1)

        // Chave estrangeira para o cliente. 
        // nullable() = permite venda sem cliente (ex: "Consumidor")
        // constrained() = liga com a tabela 'clientes'
        // onDelete('set null') = se o cliente for deletado, o campo fica nulo, mas a venda se mantém.
        $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');

        $table->decimal('total_venda', 10, 2); // Valor total (ex: 150.50)
        $table->string('forma_pagamento', 50); // "Dinheiro", "PIX", "Cartão"
        $table->decimal('valor_pago', 10, 2)->nullable(); // Quanto o cliente deu
        $table->decimal('troco', 10, 2)->nullable(); // O troco calculado

        $table->timestamps(); // Cria 'created_at' e 'updated_at'
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};
