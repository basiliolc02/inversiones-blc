<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Onza extends Model
{
    // ✅ Indicar el nombre EXACTO de la tabla
    protected $table = 'onza';  // 👈 Agrega esto
    
    protected $fillable = [
        'onza',      // ✅ Precio de la onza
        'dolar',     // ✅ Tipo de cambio
        'descuento', // ✅ Porcentaje de descuento
        'formula',   // ✅ 31.1035 por defecto
        'user_id',
    ];

    // Valor por defecto automático
    protected $attributes = [
        'formula' => 31.1035, // ✅ Siempre se guarda este valor
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
