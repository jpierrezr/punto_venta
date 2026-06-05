<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    use HasFactory;

    protected $table = 'table_compra_detalles';

    protected $fillable = [
        'compra_id',
        'producto_id',
        'nombre_producto',
        'sku',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'impuesto',
        'descuento',
        'lote',
        'fecha_vencimiento',
        'meta',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'meta' => 'array',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function producto()
    {
        return $this->belongsTo(PosProducto::class, 'producto_id');
    }
}
