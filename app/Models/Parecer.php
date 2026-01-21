<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parecer extends Model
{
    protected $table = 'pareceres';
    
    protected $fillable = [
        'user_id',
        'area_id',
        'titulo',
        'descricao',
        'status',
        'latitude',
        'longitude',
        'observacoes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
