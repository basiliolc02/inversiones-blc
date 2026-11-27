<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompraMayor extends Model
{
    protected $table = 'compra_mayors';

    protected $fillable = [
    'cliente_id', 'user_id', 'fecha_operacion',
    'onza_inicio', 'onza_cierre',
    'dolar', 'descuento', 'proconzaC',
    'peso_total', 'fino_total',
    'monto_adelanto', 'monto_saldo', 'monto_final',
    'obs', 'estado'
];
// Opcional: Indicar a Laravel qué campos pueden ser nulos
protected $casts = [
    'onza_cierre' => 'decimal:2',
];

    // Una compra → pertenece a 1 cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Cabecera → pertenece a un usuario
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación con detalles - Una compra → muchos detalles
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleCompra::class);
    }

    // ✅ Recalcular totales sumando todos los detalles
    public function actualizarTotales(): void
    {
        $this->peso_total   = $this->detalles()->sum('peso');
        $this->fino_total   = $this->detalles()->sum('fino');
        //$this->monto_total  = $this->detalles()->sum('sub_total');
        $this->save();
    }
}
