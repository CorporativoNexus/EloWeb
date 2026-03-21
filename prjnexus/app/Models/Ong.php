<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ong extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ongs';

    protected $fillable = [
        'usuario_id',
        'nome_ong',
        'cnpj',
        'descricao',
        'area_atuacao',
        'cep',          // ADICIONADO: Essencial para o funcionamento do cadastro
        'cidade',
        'estado',
        'logo',
        'instagram',
        'pix',
        'meta_doacao',
        'verificada',
        'status',
        'aprovacao'
    ];

    /**
     * A ONG pertence a um usuário responsável
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * A ONG pode receber várias doações físicas
     */
    public function doacoesFisicas()
    {
        return $this->hasMany(DoacaoFisica::class, 'ong_id');
    }

    /**
     * A ONG pode receber várias doações financeiras
     */
    public function doacoesFinanceiras()
    {
        return $this->hasMany(DoacaoFinanceira::class, 'ong_id');
    }

    /**
     * A ONG pode ter várias notícias
     */
    public function noticias()
    {
        return $this->hasMany(Noticia::class, 'ong_id');
    }

    /**
     * A ONG pode receber várias avaliações
     */
    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'ong_id');
    }

    /**
     * Relação muitos para muitos com selos
     */
    public function selos()
    {
        return $this->belongsToMany(Selo::class, 'ong_selo', 'ong_id', 'selo_id');
    }

    /**
     * Usuários que favoritaram esta ONG
     */
    public function usuariosFavoritaram()
    {
        return $this->belongsToMany(Usuario::class, 'favoritos', 'ong_id', 'usuario_id');
    }
}