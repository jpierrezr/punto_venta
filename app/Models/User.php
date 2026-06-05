<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'table_usuarios';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'empresa_id',
        'sucursal_id',
        'rol_id',
        'nombre',
        'email',
        'telefono',
        'password',
        'cargo',
        'activo',
        'email_verified_at',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'id' => 'string',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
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

    public function rol()
    {
        return $this->belongsTo(RolePermiso::class, 'rol_id');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'usuario_id');
    }

    public function hasRole(string $slug): bool
    {
        return $this->rol && $this->rol->slug === $slug;
    }

    public function scopePerEmpresa($query, int $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }

    public function scopePerSucursal($query, ?int $sucursalId)
    {
        return $sucursalId ? $query->where('sucursal_id', $sucursalId) : $query;
    }
}
