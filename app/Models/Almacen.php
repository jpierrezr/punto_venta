<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Almacen extends Model
{
    use SoftDeletes;

    protected $table = 'mg_almacen';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'ubicacion',
        'es_principal',
        'estado',
    ];

    protected $casts = [
        'es_principal' => 'boolean',
        'estado' => 'boolean',
    ];

    /**
     * Relación many-to-many con productos
     */
    public function productos()
    {
        return $this->belongsToMany(
            Producto::class,
            'mg_almacen_producto',
            'id_almacen',
            'id_producto'
        )->withPivot('stock_actual', 'stock_minimo', 'stock_maximo', 'stock_reservado')->withTimestamps();
    }

    /**
     * Relación has-many con la tabla de intersección
     */
    public function almacenProductos()
    {
        return $this->hasMany(AlmacenProducto::class, 'id_almacen');
    }

    /**
     * Scope: Almacenes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }

    /**
     * Scope: Obtener almacén principal
     */
    public function scopePrincipal($query)
    {
        return $query->where('es_principal', true)->first();
    }
}
