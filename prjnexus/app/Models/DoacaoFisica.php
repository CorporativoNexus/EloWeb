<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoacaoFisica extends Model
{
    use HasFactory;

    protected $table = 'doacoes_fisicas';

    protected $fillable = [
        'usuario_id',
        'ong_id',
        'tipo_item',
        'quantidade_item',
        'descricao_item',
        'status_item'
    ];

    // A doação física pertence a um usuário
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    // A doação física pertence a uma ONG
    public function ong()
    {
        return $this->belongsTo(Ong::class);
    }

    // Uma doação física pode estar vinculada a notícias
    public function noticias()
    {
        return $this->hasMany(Noticia::class, 'doacao_fisica_id');
    }
}