@extends('layouts.app')

@section('content')
<div class="dashboard-wrap">

    {{-- HEADER --}}
    <header class="dash-header">
        <div class="dash-header-left">
            <span class="dash-eyebrow">Painel Administrativo</span>
            <h1 class="dash-title">Central de Moderação</h1>
        </div>
        <div class="dash-counters">
            <div class="counter-pill counter-ong">
                <i class="fa-solid fa-building-ngo"></i>
                <div>
                    <strong>{{ $ongsPendentes->count() }}</strong>
                    <span>ONGs pendentes</span>
                </div>
            </div>
            <div class="counter-pill counter-news">
                <i class="fa-solid fa-newspaper"></i>
                <div>
                    <strong>{{ $noticiasPendentes->count() }}</strong>
                    <span>Notícias pendentes</span>
                </div>
            </div>
        </div>
    </header>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert-ok">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- SEÇÃO: ONGs --}}
    <section class="mod-section">
        <div class="section-label">
            <i class="fa-solid fa-building-ngo"></i>
            <h2>ONGs aguardando aprovação</h2>
        </div>

        @forelse($ongsPendentes as $ong)
            <div class="ong-card">

                {{-- Topo do card: nome + badge + localização --}}
                <div class="ong-card-top">
                    <div class="ong-avatar">{{ mb_substr($ong->nome_ong, 0, 2) }}</div>
                    <div class="ong-title-block">
                        <h3>{{ $ong->nome_ong }}</h3>
                        <div class="ong-meta-row">
                            <span class="badge badge-pending">
                                <i class="fa-solid fa-clock"></i> Aguardando
                            </span>
                            <span class="meta-item">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $ong->cidade }} — {{ $ong->estado }}
                            </span>
                            <span class="meta-item">
                                <i class="fa-solid fa-tag"></i>
                                {{ $ong->area_atuacao }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Grid de informações --}}
                <div class="ong-info-grid">

                    {{-- Dados da ONG --}}
                    <div class="info-group">
                        <p class="info-group-title">Dados da ONG</p>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-id-card"></i> CNPJ</span>
                            <span class="info-value">{{ $ong->cnpj }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-map-pin"></i> CEP</span>
                            <span class="info-value">{{ $ong->cep ?? '—' }}</span>
                        </div>
                    </div>

                    {{-- Dados do responsável --}}
                    <div class="info-group">
                        <p class="info-group-title">Responsável</p>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-user"></i> Nome</span>
                            <span class="info-value">{{ $ong->usuario->nome_usuario ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-envelope"></i> E-mail</span>
                            <span class="info-value">{{ $ong->usuario->email ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-phone"></i> Telefone</span>
                            <span class="info-value">{{ $ong->usuario->telefone ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-fingerprint"></i> CPF</span>
                            <span class="info-value">{{ $ong->usuario->cpf ?? '—' }}</span>
                        </div>
                    </div>

                    {{-- Descrição --}}
                    <div class="info-group info-group-full">
                        <p class="info-group-title">Descrição</p>
                        <p class="ong-descricao">{{ $ong->descricao }}</p>
                    </div>

                </div>

                {{-- Rodapé: ações --}}
                <div class="ong-card-actions">
                    <form method="POST" action="{{ route('admin.ong.rejeitar', $ong->id) }}">
                        @csrf
                        <button type="submit" class="btn-mod btn-reject">
                            <i class="fa-solid fa-xmark"></i> Rejeitar
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.ong.aprovar', $ong->id) }}">
                        @csrf
                        <button type="submit" class="btn-mod btn-approve">
                            <i class="fa-solid fa-check"></i> Aprovar ONG
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <div class="empty-state">
                <i class="fa-solid fa-circle-check"></i>
                <p>Nenhuma ONG aguardando aprovação.</p>
            </div>
        @endforelse
    </section>

    {{-- SEÇÃO: Notícias --}}
    <section class="mod-section">
        <div class="section-label">
            <i class="fa-solid fa-newspaper"></i>
            <h2>Notícias em moderação</h2>
        </div>

        @forelse($noticiasPendentes as $noticia)
            <div class="noticia-card">
                <div class="noticia-info">
                    <h3>{{ $noticia->titulo }}</h3>
                    <div class="ong-meta-row">
                        <span class="badge badge-pending">
                            <i class="fa-solid fa-clock"></i> Pendente
                        </span>
                        <span class="meta-item">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $noticia->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
                <div class="ong-card-actions">
                    <form method="POST" action="{{ route('admin.noticia.rejeitar', $noticia->id) }}">
                        @csrf
                        <button type="submit" class="btn-mod btn-reject">
                            <i class="fa-solid fa-xmark"></i> Rejeitar
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.noticia.aprovar', $noticia->id) }}">
                        @csrf
                        <button type="submit" class="btn-mod btn-approve">
                            <i class="fa-solid fa-check"></i> Aprovar
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fa-solid fa-circle-check"></i>
                <p>Sem notícias pendentes no momento.</p>
            </div>
        @endforelse
    </section>

</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap');

    :root {
        --primary: #0056b3;
        --primary-dark: #003d82;
        --success: #16a34a;
        --success-bg: #f0fdf4;
        --danger: #dc2626;
        --danger-bg: #fef2f2;
        --warning: #d97706;
        --warning-bg: #fffbeb;
        --surface: #ffffff;
        --surface-2: #f8fafc;
        --border: #e2e8f0;
        --text: #0f172a;
        --muted: #64748b;
        --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
        --shadow-hover: 0 4px 12px rgba(0,0,0,0.08), 0 12px 32px rgba(0,0,0,0.06);
    }

    .dashboard-wrap {
        font-family: 'DM Sans', sans-serif;
        max-width: 900px;
        margin: 0 auto;
        padding: 10px 0 60px;
        color: var(--text);
    }

    /* HEADER */
    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 32px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .dash-eyebrow {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--primary);
        display: block;
        margin-bottom: 4px;
    }

    .dash-title {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--text);
    }

    .dash-counters {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .counter-pill {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: var(--surface);
        box-shadow: var(--shadow);
    }

    .counter-pill i { font-size: 20px; }
    .counter-pill strong { display: block; font-size: 22px; font-weight: 700; line-height: 1; }
    .counter-pill span { font-size: 12px; color: var(--muted); }
    .counter-ong i { color: var(--primary); }
    .counter-news i { color: var(--warning); }

    /* ALERT */
    .alert-ok {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--success-bg);
        border: 1px solid #bbf7d0;
        border-left: 4px solid var(--success);
        color: var(--success);
        padding: 16px 20px;
        border-radius: 14px;
        margin-bottom: 28px;
        font-weight: 500;
    }

    /* SECTION */
    .mod-section { margin-bottom: 48px; }

    .section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border);
    }

    .section-label i { color: var(--primary); font-size: 18px; }
    .section-label h2 { font-size: 17px; font-weight: 700; }

    /* ONG CARD */
    .ong-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        overflow: hidden;
        transition: box-shadow 0.25s, transform 0.25s;
    }

    .ong-card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    .ong-card-top {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 22px 24px 18px;
        border-bottom: 1px solid var(--border);
        background: var(--surface-2);
    }

    .ong-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        font-weight: 700;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .ong-title-block h3 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .ong-meta-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .meta-item {
        font-size: 13px;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.03em;
    }

    .badge-pending {
        background: var(--warning-bg);
        color: var(--warning);
        border: 1px solid #fde68a;
    }

    /* INFO GRID */
    .ong-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        padding: 0;
    }

    .info-group {
        padding: 20px 24px;
        border-right: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }

    .info-group:nth-child(even) { border-right: none; }
    .info-group-full {
        grid-column: 1 / -1;
        border-right: none;
        border-bottom: none;
    }

    .info-group-title {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--primary);
        margin-bottom: 12px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        border-bottom: 1px solid var(--border);
        font-size: 13.5px;
    }

    .info-row:last-child { border-bottom: none; }

    .info-label {
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        white-space: nowrap;
    }

    .info-value {
        font-family: 'DM Mono', monospace;
        font-size: 12.5px;
        color: var(--text);
        text-align: right;
        word-break: break-all;
    }

    .ong-descricao {
        font-size: 14px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* AÇÕES */
    .ong-card-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        background: var(--surface-2);
        border-top: 1px solid var(--border);
    }

    .btn-mod {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 12px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .btn-approve {
        background: var(--success);
        color: white;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
    }

    .btn-approve:hover {
        background: #15803d;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.35);
    }

    .btn-reject {
        background: var(--surface);
        color: var(--danger);
        border: 1.5px solid #fca5a5;
    }

    .btn-reject:hover {
        background: var(--danger-bg);
        border-color: var(--danger);
        transform: translateY(-2px);
    }

    /* NOTICIA CARD */
    .noticia-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
        padding: 18px 22px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .noticia-card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    .noticia-info h3 { font-size: 15px; font-weight: 600; margin-bottom: 8px; }
    .noticia-card .ong-card-actions {
        padding: 0;
        background: transparent;
        border: none;
    }

    /* EMPTY STATE */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 48px;
        color: var(--muted);
        background: var(--surface);
        border: 1px dashed var(--border);
        border-radius: 16px;
        text-align: center;
    }

    .empty-state i { font-size: 28px; color: var(--success); }
    .empty-state p { font-size: 15px; font-weight: 500; }

    @media (max-width: 640px) {
        .ong-info-grid { grid-template-columns: 1fr; }
        .info-group { border-right: none; }
        .dash-header { flex-direction: column; }
    }
</style>
@endsection