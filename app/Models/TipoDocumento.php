<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    use HasFactory;

    protected $table = 'table_tipodocumentoventa';

    protected $fillable = [
        'TipoDoc',
        'VaRegVenta',
        'CodSunat',
        'TipoDocSunat',
        'TieneIgv',
        'LimiteItems',
        'CodigoIgv',
        'Orden',
        'EsElectronico',
        'Oculto',
    ];
}
