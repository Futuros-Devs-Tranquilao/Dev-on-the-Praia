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

        // Só adiciona 'preco' se ela NÃO existir
        if (!Schema::hasColumn('produtos', 'preco')) {
            $table->decimal('preco', 8, 2);
        }

        // Só adiciona 'detalhes' se ela NÃO existir
        if (!Schema::hasColumn('produtos', 'detalhes')) {
            $table->text('detalhes')->nullable();
        }

    });
}

    public function down(): void
{
    Schema::table('produtos', function (Blueprint $table) {

        // Só remove 'preco' se ela EXISTIR
        if (Schema::hasColumn('produtos', 'preco')) {
            $table->dropColumn('preco');
        }

        // Só remove 'detalhes' se ela EXISTIR
        if (Schema::hasColumn('produtos', 'detalhes')) {
            $table->dropColumn('detalhes');
        }

    });
}
};