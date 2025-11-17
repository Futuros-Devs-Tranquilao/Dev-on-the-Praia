<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    /**
     * Os atributos que podem ser atribuídos em massa.
     *
     * @var array
     */
    protected $fillable = [
        'nome', 
        'quant', 
        'quantDesejada',
        'preco',    // <-- Adicionado
        'detalhes'  // <-- Adicionado
    ];
    // No seu 'Produto.php' que já existe, adicione este método:

// Relação: Um Produto pode estar em MUITOS Itens de Venda
public function vendaItens()
{
    return $this->hasMany(VendaItem::class);
}
}
