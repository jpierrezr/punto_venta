<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermiso extends Model
{
    use HasFactory;

    protected $table = 'table_roles_permisos';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'permisos',
        'activo',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'permisos' => 'array',
        'activo' => 'boolean',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function usuarios()
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
