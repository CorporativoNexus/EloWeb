<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Avaliacao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'avaliacoes';

    protected $fillable = [
        'usuario_id',
        'ong_id',
        'nota',
        'comentario'
    ];

    // A avaliação pertence a um usuário
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    // A avaliação pertence a uma ONG
    public function ong()
    {
        return $this->belongsTo(Ong::class);
    }
}