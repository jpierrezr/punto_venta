<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'table_ventas';

    protected $fillable = [
        'empresa_id',
        'sucursal_id',
        'usuario_id',
        'cliente_id',
        'documento',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'metodo_pago',
        'estado_pago',
        'tipo_venta',
        'fecha_venta',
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
        'fecha_venta' => 'datetime',
        'informacion_adicional' => 'array',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class, 'venta_id');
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
