<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'direccion', 'identificador_unico'];

    // Relación: Un Lote tiene muchos vendedores
    public function vendedores()
    {
        return $this->hasMany(Vendedor::class);
    }
}