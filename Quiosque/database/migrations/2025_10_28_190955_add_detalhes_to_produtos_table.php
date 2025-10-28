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
            // Adiciona a coluna de preço
            // Usamos decimal para dinheiro (8 dígitos no total, 2 depois da vírgula)
            $table->decimal('preco', 8, 2)->after('quantDesejada');
            
            // Adiciona a coluna de detalhes
            // Usamos text para descrições longas e nullable() por ser opcional
            $table->text('detalhes')->nullable()->after('preco');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            // Remove as colunas se a migration for revertida
            $table->dropColumn(['preco', 'detalhes']);
        });
    }
};