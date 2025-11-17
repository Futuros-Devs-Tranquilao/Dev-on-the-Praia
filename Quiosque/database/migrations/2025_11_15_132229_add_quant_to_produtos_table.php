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
    Schema::table('produtos', function (Blueprint $table) {
        // Adiciona a coluna 'quant' (quantidade/estoque)
        // 'default(0)' garante que novos produtos comecem com estoque 0
        $table->integer('quant')->default(0)->after('preco');
    });
}

    // E o método down() para reverter:
    public function down(): void
{
    Schema::table('produtos', function (Blueprint $table) {
        $table->dropColumn('quant');
    });
}};