<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Denuncia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'denuncias';

    protected $fillable = [
        'usuario_id',
        'usuario_alvo_id',
        'ong_alvo_id',
        'motivo',
        'descricao',
        'status'
    ];

    // Usuário que fez a denúncia
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    // Usuário que foi denunciado
    public function usuarioAlvo()
    {
        return $this->belongsTo(Usuario::class, 'usuario_alvo_id');
    }

    // ONG que foi denunciada
    public function ongAlvo()
    {
        return $this->belongsTo(Ong::class, 'ong_alvo_id');
    }
}