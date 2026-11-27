<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entrega extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha_abierta',
        'inversion',
        'pesoE',
        'pesoF',
        'ley',
        'venta',
        'ganancia',
        'fecha_cierre',
        'obs',
        'estado',
        'user_id',
    ];

    protected $casts = [
        'fecha_abierta' => 'date',
        'fecha_cierre' => 'date',
    ];

    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}