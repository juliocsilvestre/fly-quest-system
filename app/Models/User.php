<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'password',
        'perfil',
    ];

    protected $hidden = [
        'password',
    ];

    public function pareceres()
    {
        return $this->hasMany(Parecer::class);
    }
}
