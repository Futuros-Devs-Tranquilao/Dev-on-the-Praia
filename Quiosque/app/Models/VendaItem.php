<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Importe os outros models
use App\Models\Venda;
use App\Models\Produto;

class VendaItem extends Model
{
    use HasFactory;


    protected $table = 'venda_itens';
    /**
     * Os atributos que podem ser atribuídos em massa.
     */
    protected $fillable = [
        'venda_id',      // <-- ADICIONADO AQUI
        'produto_id',    // <-- ADICIONADO AQUI
        'quantidade',
        'preco_unitario',
    ];

    /**
     * Relação: Um Item PERTENCE A UMA Venda
     */
    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }

    /**
     * Relação: Um Item PERTENCE A UM Produto
     */
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}