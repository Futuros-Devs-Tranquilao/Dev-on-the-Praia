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
    Schema::table('vendas', function (Blueprint $table) {
        // Adiciona a coluna 'user_id' (para o funcionário)
        // 'nullable' = permite vendas antigas (ou sem funcionário)
        // 'constrained' = liga com a tabela 'users'
        // 'onDelete('set null')' = se o funcionário for demitido/deletado,
        // o histórico da venda se mantém, mas o ID do funcionário fica nulo.
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->after('cliente_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            //
        });
    }
};
