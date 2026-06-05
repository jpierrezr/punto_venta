<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlmacenProducto extends Model
{
    protected $table = 'mg_almacen_producto';

    protected $fillable = [
        'id_almacen',
        'id_producto',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
        'stock_reservado',
    ];

    protected $casts = [
        'stock_actual' => 'integer',
        'stock_minimo' => 'integer',
        'stock_maximo' => 'integer',
        'stock_reservado' => 'integer',
    ];

    /**
     * Relación: Pertenece a un almacén
     */
    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'id_almacen');
    }

    /**
     * Relación: Pertenece a un producto
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    /**
     * Accesor: Stock disponible (stock actual - stock reservado)
     */
    public function getStockDisponibleAttribute()
    {
        return $this->stock_actual - $this->stock_reservado;
    }

    /**
     * Scope: Productos con bajo stock
     */
    public function scopeBajoStock($query)
    {
        return $query->whereRaw('stock_actual <= stock_minimo');
    }

    /**
     * Scope: Productos sobre stock máximo
     */
    public function scopeSobreStock($query)
    {
        return $query->whereRaw('stock_actual > stock_maximo');
    }
}
