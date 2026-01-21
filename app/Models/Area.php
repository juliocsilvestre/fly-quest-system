<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'areas';
    
    protected $fillable = [
        'nome',
        'tipo',
        'geojson',
        'cor_exibicao',
        'descricao',
    ];

    protected $casts = [
        'geojson' => 'array',
    ];

    public function pareceres()
    {
        return $this->hasMany(Parecer::class);
    }
}
