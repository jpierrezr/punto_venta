<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'table_empresas';

    protected $fillable = [
        'nombre',
        'rubro',
        'razon_social',
        'tipo_documento',
        'documento',
        'email',
        'telefono',
        'direccion',
        'ciudad',
        'website',
        'activo',
        'configuracion',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'configuracion' => 'array',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function sucursales()
    {
        return $this->hasMany(Sucursal::class, 'empresa_id');
    }

    public function usuarios()
    {
        return $this->hasMany(User::class, 'empresa_id');
    }

    public function productos()
    {
        return $this->hasMany(PosProducto::class, 'empresa_id');
    }
}
