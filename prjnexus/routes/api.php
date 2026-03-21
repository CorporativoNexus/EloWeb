<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\OngController;
use App\Http\Controllers\DoacaoFisicaController;
use App\Http\Controllers\DoacaoFinanceiraController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\DenunciaController;
use App\Http\Controllers\SeloController;
use App\Http\Controllers\ImpactoController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\PerfilController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



// USUÁRIOS
Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);


// ONGS
Route::get('/ongs', [OngController::class, 'index']);
Route::get('/ongs/{id}', [OngController::class, 'show']);



//progresso da meta de arrecadação 
Route::get('/ongs/{id}/progresso', [OngController::class, 'progressoMeta']);


 //DOAÇÕES FINANCEIRAS
Route::get('/doacoes-financeiras', [DoacaoFinanceiraController::class, 'index']);
Route::post('/doacoes-financeiras', [DoacaoFinanceiraController::class, 'store']);


// DOAÇÕES FÍSICAS
Route::get('/doacoes-fisicas', [DoacaoFisicaController::class, 'index']);
Route::post('/doacoes-fisicas', [DoacaoFisicaController::class, 'store']);


// AVALIAÇÕES
Route::post('/avaliacoes', [AvaliacaoController::class, 'store']);


// NOTÍCIAS
Route::get('/noticias', [NoticiaController::class, 'feed']);


// DENÚNCIAS
Route::post('/denuncias', [DenunciaController::class, 'store']);


//SELOS
Route::get('/selos', [SeloController::class, 'index']);
Route::post('/selos', [SeloController::class, 'store']);

//vincular selo a ONG 
Route::post('/selos/vincular', [SeloController::class, 'vincularSelo']);

// listar selos de uma ONG 
Route::get('/ongs/{id}/selos', [SeloController::class, 'selosDaOng']);


//RANKING DE ONGS
Route::get('/ranking', [RankingController::class, 'ranking']);


//IMPACTO DA PLATAFORMA
Route::get('/impacto', [ImpactoController::class, 'global']);


//PERFIL
Route::get('/perfil/usuario/{id}', [PerfilController::class,'usuario']);
Route::get('/perfil/ong/{id}', [PerfilController::class,'ong']);