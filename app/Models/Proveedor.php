<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'table_proveedores';

    protected $fillable = [
        'empresa_id',
        'sucursal_id',
        'nombre',
        'documento',
        'telefono',
        'email',
        'direccion',
        'activo',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
}
