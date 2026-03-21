<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Selo extends Model
{
    use HasFactory;

    protected $table = 'selos';

    protected $fillable = [
        'nome',
        'descricao',
        'imagem'
    ];

    // Um selo pode estar vinculado a várias ONGs
    public function ongs()
    {
        return $this->belongsToMany(Ong::class, 'ong_selo');
    }
}