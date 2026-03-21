<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $table = 'usuarios';

    /**
     * Os atributos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'nome_usuario',
        'email',
        'cpf',
        'password',
        'telefone',
        'cidade',      // ADICIONADO: Necessário para a nova migration
        'estado',      // ADICIONADO: Necessário para a nova migration
        'tipo_usuario',
        'foto'
    ];

    /**
     * Os atributos que devem ficar ocultos em arrays (JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Os atributos que devem ser convertidos (cast).
     */
    protected $casts = [
        'password' => 'hashed', // Garante o tratamento correto da senha no Laravel 10/11
    ];

    // --- RELACIONAMENTOS ---

    /**
     * Um usuário responsável pode ter uma ONG vinculada (1 para 1)
     */
    public function ong()
    {
        return $this->hasOne(Ong::class, 'usuario_id');
    }

    /**
     * Um usuário pode fazer várias doações físicas
     */
    public function doacoesFisicas()
    {
        return $this->hasMany(DoacaoFisica::class, 'usuario_id');
    }

    /**
     * Um usuário pode fazer várias doações financeiras
     */
    public function doacoesFinanceiras()
    {
        return $this->hasMany(DoacaoFinanceira::class, 'usuario_id');
    }

    /**
     * Um usuário pode fazer várias avaliações
     */
    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'usuario_id');
    }

    /**
     * Um usuário pode fazer várias denúncias
     */
    public function denuncias()
    {
        return $this->hasMany(Denuncia::class, 'usuario_id');
    }

    /**
     * Um usuário pode favoritar várias ONGs (Muitos para Muitos)
     */
    public function ongsFavoritas()
    {
        return $this->belongsToMany(Ong::class, 'favoritos', 'usuario_id', 'ong_id');
    }
}