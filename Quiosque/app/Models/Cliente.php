<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = ['nome','email','telefone',];
    // No seu 'Cliente.php' (você deve ter um), adicione este método:

// Relação: Um Cliente pode ter MUITAS Vendas
public function vendas()
{
    return $this->hasMany(Venda::class);
}
}
