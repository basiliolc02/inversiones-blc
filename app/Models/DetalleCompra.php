<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleCompra extends Model
{
    protected $fillable = [
        'peso',
        'ley',
        'fino',
        'sub_total',
        'compra_mayor_id',
        'user_id',
    ];

    public function compraMayor(): BelongsTo
    {
        return $this->belongsTo(CompraMayor::class, 'compra_mayor_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ✅ SIN eventos saving/saved/deleted — control total desde el controlador
}