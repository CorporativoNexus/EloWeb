<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoacaoFinanceira extends Model
{
    use HasFactory;

    protected $table = 'doacoes_financeiras';

    protected $fillable = [
        'usuario_id',
        'ong_id',
        'valor',
        'comprovante',
        'status',
        'data_doacao'
    ];

    // A doação financeira pertence a um usuário
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    // A doação financeira pertence a uma ONG
    public function ong()
    {
        return $this->belongsTo(Ong::class);
    }
}