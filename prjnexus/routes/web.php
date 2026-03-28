<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NoticiaController;

/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

// home pública
Route::get('/', [PaginaController::class, 'home'])->name('home');

// tela central de acesso
Route::get('/acesso', function () {
    return view('auth.acesso');
})->name('acesso');

// perfis públicos
Route::get('/perfil/usuario/{id}', [PaginaController::class, 'perfilUsuario'])->name('perfil.usuario');
Route::get('/perfil/ong/{id}', [PaginaController::class, 'perfilOng'])->name('perfil.ong');

// feed público de notícias aprovadas
Route::get('/noticias', [NoticiaController::class, 'feed'])->name('noticias.feed');


/*
|--------------------------------------------------------------------------
| LOGIN SEPARADO
|--------------------------------------------------------------------------
*/

// login usuário comum
Route::get('/login/usuario', [AuthController::class, 'mostrarLoginUsuario'])->name('login.usuario');
Route::post('/login/usuario', [AuthController::class, 'loginUsuario']);

// login responsável ONG
Route::get('/login/ong', [AuthController::class, 'mostrarLoginOng'])->name('login.ong');
Route::post('/login/ong', [AuthController::class, 'loginOng']);

// login admin
Route::get('/login/admin', [AuthController::class, 'mostrarLoginAdmin'])->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'loginAdmin']);

// logout geral
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| CADASTROS
|--------------------------------------------------------------------------
*/

// cadastro usuário
Route::get('/cadastro/usuario', [AuthController::class, 'mostrarCadastroUsuario'])->name('cadastro.usuario');
Route::post('/cadastro/usuario', [AuthController::class, 'cadastrarUsuario']);

// cadastro ONG
Route::get('/cadastro/ong', [AuthController::class, 'mostrarCadastroOng'])->name('cadastro.ong');
Route::post('/cadastro/ong', [AuthController::class, 'cadastrarOng']);


/*
|--------------------------------------------------------------------------
| ÁREA DO USUÁRIO
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'tipo:usuario'])->group(function () {
    Route::get('/usuario/dashboard', function () {
        return view('dashboards.usuario');
    })->name('usuario.dashboard');
});


/*
|--------------------------------------------------------------------------
| ÁREA DA ONG
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'tipo:responsavel_ong'])->group(function () {
    Route::get('/ong/dashboard', function () {
        return view('dashboards.ong');
    })->name('ong.dashboard');

    // cadastro de notícia pela área da ONG
    Route::post('/ong/noticias', [NoticiaController::class, 'store'])->name('ong.noticias.store');
});


/*
|--------------------------------------------------------------------------
| ÁREA DO ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'tipo:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/ongs', [AdminController::class, 'ongs'])->name('admin.ongs');
    Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
    Route::get('/admin/noticias', [AdminController::class, 'noticias'])->name('admin.noticias');
    Route::get('/admin/mapaOngs', [AdminController::class, 'mapaOngs'])->name('admin.mapaOngs');

    Route::post('/admin/ong/{id}/aprovar', [AdminController::class, 'aprovarOng'])->name('admin.ong.aprovar');
    Route::post('/admin/ong/{id}/rejeitar', [AdminController::class, 'rejeitarOng'])->name('admin.ong.rejeitar');
    Route::post('/admin/ong/{id}/atualizar', [AdminController::class, 'atualizarOng'])->name('admin.ong.atualizar');
    Route::post('/admin/ong/{id}/excluir', [AdminController::class, 'excluirOng'])->name('admin.ong.excluir');

    Route::post('/admin/noticia/{id}/aprovar', [AdminController::class, 'aprovarNoticia'])->name('admin.noticia.aprovar');
    Route::post('/admin/noticia/{id}/rejeitar', [AdminController::class, 'rejeitarNoticia'])->name('admin.noticia.rejeitar');

    Route::post('/admin/usuario/{id}/atualizar', [AdminController::class, 'atualizarUsuario'])->name('admin.usuario.atualizar');
    Route::post('/admin/usuario/{id}/excluir', [AdminController::class, 'excluirUsuario'])->name('admin.usuario.excluir');

    Route::get('/ongs-por-estado', [AdminController::class, 'ongsPorEstado'])
        ->name('admin.ongs-por-estado');

});