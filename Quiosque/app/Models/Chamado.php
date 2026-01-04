<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chamado extends Model
{
    use HasFactory;

    // Permite que estes campos sejam salvos no banco
    protected $fillable = [
        'titulo',
        'categoria',
        'descricao',
        'status'
    ];
}
