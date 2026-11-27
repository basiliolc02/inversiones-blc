<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $fillable = [
        'grupo_id',
        'fecha_operacion',
        'pesoC',
        'precio_gramo',
        'total_compra',
        'pesoR',
        'residuos',
        'onza',
        'ley',
        'ley_peso',
        'cliente_id',
        'entrega_id',
        'descuento',
        'obs',
        'estado',
        'user_id',
    ];


    protected $casts = [
        'fecha_operacion' => 'date',
        'onza' => 'decimal:2',
        'ley' => 'decimal:4',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function entrega()
    {
        return $this->belongsTo(Entrega::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
