<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'noticias';

    protected $fillable = [
        'titulo',
        'resumo',
        'conteudo',
        'imagem',
        'tipo',
        'ong_id',
        'doacao_fisica_id',
        'link_externo',
        'status',
        'views',
        'aprovacao'
    ];

    // A notícia pertence a uma ONG
    public function ong()
    {
        return $this->belongsTo(Ong::class);
    }

    // A notícia pode estar vinculada a uma doação física
    public function doacaoFisica()
    {
        return $this->belongsTo(DoacaoFisica::class, 'doacao_fisica_id');
    }
}