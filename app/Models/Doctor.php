<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Doctor extends Model
{
    protected $table = 'doctores';

    protected $fillable = [
        'nombre',
        'apellido',
        'slug',
        'grado',
        'grado_prefijo',
        'alias',
        'profesion',
        'consultorio',
        'area',
        'costo_consulta',
        'telefono',
        'imagen',
        'imagen_perfil',
        'especialidad_id',
    ];

    protected $casts = [
        'costo_consulta' => 'decimal:2',
    ];

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }
}
