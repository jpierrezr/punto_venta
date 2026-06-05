<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'table_compras';

    protected $fillable = [
        'empresa_id',
        'sucursal_id',
        'proveedor_id',
        'documento',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'metodo_pago',
        'estado_pago',
        'tipo_compra',
        'fecha_compra',
        'observaciones',
        'informacion_adicional',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_compra' => 'datetime',
        'informacion_adicional' => 'array',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class, 'compra_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function scopePorEmpresa($query, int $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }

    public function scopePorSucursal($query, ?int $sucursalId)
    {
        return $sucursalId ? $query->where('sucursal_id', $sucursalId) : $query;
    }
}
