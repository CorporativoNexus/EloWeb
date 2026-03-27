<?php

namespace App\Http\Controllers;

use App\Models\Ong;
use App\Models\Noticia;
use App\Models\Usuario;
use App\Models\DoacaoFinanceira;
use App\Models\DoacaoFisica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Moderação
        $ongsPendentes = Ong::with('usuario')
            ->where('aprovacao', 'pendente')
            ->orderBy('created_at', 'desc')
            ->get();

        $noticiasPendentes = Noticia::where('aprovacao', 'pendente')
            ->orderBy('created_at', 'desc')
            ->get();

        // Cards de resumo
        $totalOngs = Ong::where('aprovacao', 'aprovada')->count();
        $totalUsuarios = Usuario::where('tipo_usuario', 'usuario')->count();
        $totalNoticias = Noticia::where('aprovacao', 'aprovada')->count();

        // Total movimentado em doações confirmadas
        $totalMovimentado = DoacaoFinanceira::where('status', 'confirmada')->sum('valor');

        // ONG que mais recebeu doações financeiras
        $ongMaisArrecadou = DB::table('ongs as o')
            ->joinSub(
                DB::table('doacoes_financeiras')
                    ->select('ong_id', DB::raw('SUM(valor) as total_arrecadado'))
                    ->where('status', 'confirmada')
                    ->groupBy('ong_id'),
                'd',
                'o.id',
                '=',
                'd.ong_id'
            )
            ->whereNull('o.deleted_at')
            ->orderByDesc('d.total_arrecadado')
            ->select('o.*', 'd.total_arrecadado')
            ->first();

        // Doações financeiras pendentes de confirmação
        $doacoesFinanceirasPendentes = DoacaoFinanceira::where('status', 'pendente')->count();

        // Doações físicas pendentes de aprovação
        $doacoesFisicasPendentes = DoacaoFisica::where('status_item', 'pendente')->count();

        // Gráfico: ONGs aprovadas por mês (últimos 6 meses)
        $ongsPorMes = Ong::select(
            DB::raw("DATE_FORMAT(created_at, '%m/%Y') as mes"),
            DB::raw('COUNT(*) as total')
        )
            ->where('aprovacao', 'aprovada')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('mes')
            ->orderBy('created_at')
            ->get();

        // Gráfico: novos usuários por mês (últimos 6 meses)
        $usuariosPorMes = Usuario::select(
            DB::raw("DATE_FORMAT(created_at, '%m/%Y') as mes"),
            DB::raw('COUNT(*) as total')
        )
            ->where('tipo_usuario', 'usuario')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('mes')
            ->orderBy('created_at')
            ->get();

        // Gráfico: valor arrecadado por mês (últimos 6 meses)
        $arrecadadoPorMes = DoacaoFinanceira::select(
            DB::raw("DATE_FORMAT(data_doacao, '%m/%Y') as mes"),
            DB::raw('SUM(valor) as total')
        )
            ->where('status', 'confirmada')
            ->where('data_doacao', '>=', now()->subMonths(6))
            ->groupBy('mes')
            ->orderBy('data_doacao')
            ->get();

        return view('admin.dashboard', compact(
            'ongsPendentes',
            'noticiasPendentes',
            'totalOngs',
            'totalUsuarios',
            'totalNoticias',
            'totalMovimentado',
            'ongMaisArrecadou',
            'doacoesFinanceirasPendentes',
            'doacoesFisicasPendentes',
            'ongsPorMes',
            'usuariosPorMes',
            'arrecadadoPorMes'
        ));
    }
    public function ongs(Request $request)
    {
        $query = Ong::with('usuario');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('area_atuacao')) {
            $query->where('area_atuacao', $request->area_atuacao);
        }

        if ($request->filled('aprovacao')) {
            $query->where('aprovacao', $request->aprovacao);
        }

        $ordem = $request->get('ordem', 'recentes');
        $query->orderBy('created_at', $ordem === 'antigas' ? 'asc' : 'desc');

        $ongs = $query->get();
        $estados = Ong::distinct()->pluck('estado')->sort()->values();
        $areasAtuacao = Ong::distinct()->pluck('area_atuacao')->sort()->values();

        return view('admin.ongs', compact('ongs', 'estados', 'areasAtuacao', 'ordem'));
    }

    public function atualizarOng(Request $request, $id)
    {
        $ong = Ong::findOrFail($id);
        $ong->update($request->only([
            'nome_ong',
            'area_atuacao',
            'cidade',
            'estado',
            'descricao',
            'verificada'
        ]));
        return back()->with('success', 'ONG atualizada com sucesso.');
    }

    public function excluirOng($id)
    {
        Ong::findOrFail($id)->delete();
        return back()->with('success', 'ONG excluída com sucesso.');
    }

    public function aprovarOng($id)
    {
        $ong = Ong::findOrFail($id);

        // marca como aprovada (ajusta conforme seu banco)
        $ong->aprovacao = 'aprovada'; // ou 1, se for boolean/int
        $ong->save();

        return back()->with('success', 'ONG aprovada com sucesso.');
    }

    public function usuarios(Request $request)
    {
        $query = Usuario::query();

        if ($request->filled('tipo')) {
            $query->where('tipo_usuario', $request->tipo);
        }

        if ($request->filled('busca')) {
            $query->where(function ($q) use ($request) {
                $q->where('nome_usuario', 'like', '%' . $request->busca . '%')
                    ->orWhere('email', 'like', '%' . $request->busca . '%');
            });
        }

        $ordem = $request->get('ordem', 'recentes');
        $query->orderBy('created_at', $ordem === 'antigas' ? 'asc' : 'desc');

        $usuarios = $query->get();

        return view('admin.usuarios', compact('usuarios', 'ordem'));
    }

    public function atualizarUsuario(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->update($request->only([
            'nome_usuario',
            'email',
            'telefone',
            'tipo_usuario'
        ]));
        return back()->with('success', 'Usuário atualizado com sucesso.');
    }

    public function excluirUsuario($id)
    {
        Usuario::findOrFail($id)->delete();
        return back()->with('success', 'Usuário excluído com sucesso.');
    }

}
