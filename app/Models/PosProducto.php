<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosProducto extends Model
{
    use HasFactory;

    protected $table = 'table_productos';

    protected $fillable = [
        'empresa_id',
        'sucursal_id',
        'sku',
        'nombre',
        'descripcion',
        'categoria',
        'marca',
        'unidad_medida',
        'precio_costo',
        'precio_venta',
        'stock',
        'stock_minimo',
        'lote',
        'fecha_vencimiento',
        'atributos',
        'activo',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'precio_costo' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
        'fecha_vencimiento' => 'date',
        'atributos' => 'array',
        'activo' => 'boolean',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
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

    public function scopeBuscar($query, ?string $termino)
    {
        if (!$termino) {
            return $query;
        }

        return $query->where(function ($query) use ($termino) {
            $query->where('nombre', 'ilike', "%{$termino}%")
                  ->orWhere('sku', 'ilike', "%{$termino}%")
                  ->orWhere('descripcion', 'ilike', "%{$termino}%");
        });
    }
}
