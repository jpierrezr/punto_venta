<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoriaProducto extends Model
{
    use SoftDeletes;

    protected $table = 'mg_categoria_producto';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_padre_id',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    /**
     * Relación: Una categoría tiene muchos productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_categoria');
    }

    /**
     * Relación: Una categoría puede tener una categoría padre (para subcategorías)
     */
    public function categoriaPadre()
    {
        return $this->belongsTo(CategoriaProducto::class, 'categoria_padre_id');
    }

    /**
     * Relación: Una categoría puede tener muchas subcategorías
     */
    public function subcategorias()
    {
        return $this->hasMany(CategoriaProducto::class, 'categoria_padre_id');
    }
}
