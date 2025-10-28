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
}