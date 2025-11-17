<?php

// 1. Verifique se o namespace está CORRETO
namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// 2. Verifique se você está IMPORTANDO os outros models
use App\Models\VendaItem;
use App\Models\Cliente;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'total_venda',
        'forma_pagamento',
        'valor_pago',
        'troco',
    ];

    // Relação: Uma Venda TEM MUITOS Itens
    public function items()
    {
        return $this->hasMany(VendaItem::class);
    }

    // Relação: Uma Venda PERTENCE A UM Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}