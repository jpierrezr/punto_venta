<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;

    protected $table = 'mg_producto';

    protected $fillable = [
        'codigo',
        'codigo_sunat',
        'nombre',
        'descripcion',
        'id_marca',
        'id_categoria',
        'id_unidad_medida',
        'precio_unitario',
        'igv',
        'precio_con_igv',
        'costo_unitario',
        'estado',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'igv' => 'decimal:2',
        'precio_con_igv' => 'decimal:2',
        'costo_unitario' => 'decimal:2',
        'estado' => 'boolean',
    ];

    /**
     * Relación: Un producto pertenece a una marca
     */
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    /**
     * Relación: Un producto pertenece a una categoría
     */
    public function categoria()
    {
        return $this->belongsTo(CategoriaProducto::class, 'id_categoria');
    }

    /**
     * Relación: Un producto pertenece a una unidad de medida
     */
    public function unidadMedida()
    {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad_medida');
    }

    /**
     * Relación: Un producto tiene muchos registros en almacenes (many-to-many)
     */
    public function almacenes()
    {
        return $this->belongsToMany(
            Almacen::class,
            'mg_almacen_producto',
            'id_producto',
            'id_almacen'
        )->withPivot('stock_actual', 'stock_minimo', 'stock_maximo', 'stock_reservado')->withTimestamps();
    }

    /**
     * Relación: Un producto tiene muchos registros de almacén-producto
     */
    public function almacenProductos()
    {
        return $this->hasMany(AlmacenProducto::class, 'id_producto');
    }

    /**
     * Accesor: Calcula el margen de ganancia
     */
    public function getMargenAttribute()
    {
        if ($this->costo_unitario > 0) {
            return (($this->precio_unitario - $this->costo_unitario) / $this->costo_unitario) * 100;
        }
        return 0;
    }

    /**
     * Accesor: Calcula la ganancia en soles
     */
    public function getGananciaAttribute()
    {
        return $this->precio_unitario - $this->costo_unitario;
    }

    /**
     * Scope: Productos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }

    /**
     * Scope: Productos inactivos
     */
    public function scopeInactivos($query)
    {
        return $query->where('estado', false);
    }

    /**
     * Scope: Búsqueda por nombre o código
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where('nombre', 'like', "%{$termino}%")
                     ->orWhere('codigo', 'like', "%{$termino}%");
    }
}
