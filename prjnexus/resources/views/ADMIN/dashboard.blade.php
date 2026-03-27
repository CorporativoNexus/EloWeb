@extends('layouts.navbar')

@section('content')
    <div class="dashboard-wrap">

        {{-- HEADER --}}
        <header class="dash-header">
            <div class="dash-header-top">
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
                <div class="counter-pill counter-money">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <div>
                        <strong>{{ $doacoesFinanceirasPendentes }}</strong>
                        <span>Doações $ pendentes</span>
                    </div>
                </div>
                <div class="counter-pill counter-box">
                    <i class="fa-solid fa-box-open"></i>
                    <div>
                        <strong>{{ $doacoesFisicasPendentes }}</strong>
                        <span>Doações físicas</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- CARDS DE RESUMO --}}
        <div class="resumo-grid">
            <div class="resumo-card">
                <div class="resumo-icon icon-blue"><i class="fa-solid fa-building-ngo"></i></div>
                <div>
                    <span class="resumo-label">ONGs aprovadas</span>
                    <strong class="resumo-valor">{{ $totalOngs }}</strong>
                </div>
            </div>
            <div class="resumo-card">
                <div class="resumo-icon icon-green"><i class="fa-solid fa-users"></i></div>
                <div>
                    <span class="resumo-label">Doadores cadastrados</span>
                    <strong class="resumo-valor">{{ $totalUsuarios }}</strong>
                </div>
            </div>
            <div class="resumo-card">
                <div class="resumo-icon icon-emerald"><i class="fa-solid fa-circle-dollar-to-slot"></i></div>
                <div>
                    <span class="resumo-label">Total movimentado</span>
                    <strong class="resumo-valor">R$ {{ number_format($totalMovimentado, 2, ',', '.') }}</strong>
                </div>
            </div>
            <div class="resumo-card">
                <div class="resumo-icon icon-yellow"><i class="fa-solid fa-newspaper"></i></div>
                <div>
                    <span class="resumo-label">Notícias aprovadas</span>
                    <strong class="resumo-valor">{{ $totalNoticias }}</strong>
                </div>
            </div>
        </div>

        {{-- NAVEGAÇÃO RÁPIDA --}}
        <div class="nav-grid">
            <a href="{{ route('admin.ongs') }}" class="nav-card">
                <div class="nav-icon icon-blue"><i class="fa-solid fa-building-ngo"></i></div>
                <div>
                    <strong>Gerenciar ONGs</strong>
                    <span>Aprovar, editar e excluir ONGs</span>
                </div>
                <i class="fa-solid fa-arrow-right nav-arrow"></i>
            </a>
            <a href="{{ route('admin.usuarios') }}" class="nav-card">
                <div class="nav-icon icon-green"><i class="fa-solid fa-users"></i></div>
                <div>
                    <strong>Gerenciar Usuários</strong>
                    <span>Editar e excluir usuários</span>
                </div>
                <i class="fa-solid fa-arrow-right nav-arrow"></i>
            </a>
        </div>

        {{-- DESTAQUE: Exibe a ONG com maior performance financeira --}}
        @if($ongMaisArrecadou)
            <div class="destaque-card">
                <div class="destaque-icon"><i class="fa-solid fa-trophy"></i></div>
                <div class="destaque-info">
                    <span class="destaque-label">ONG que mais arrecadou</span>
                    <strong class="destaque-nome">{{ $ongMaisArrecadou->nome_ong }}</strong>
                    <span class="destaque-sub">{{ $ongMaisArrecadou->area_atuacao }} · {{ $ongMaisArrecadou->cidade }},
                        {{ $ongMaisArrecadou->estado }}</span>
                </div>
                <div class="destaque-valor">R$ {{ number_format($ongMaisArrecadou->total_arrecadado, 2, ',', '.') }}</div>
            </div>
        @endif

        {{-- GRÁFICOS --}}
        <div class="graficos-grid">
            <div class="grafico-card">
                <p class="grafico-titulo">ONGs aprovadas por mês</p>
                <div class="grafico-wrap"><canvas id="graficoOngs"></canvas></div>
            </div>
            <div class="grafico-card">
                <p class="grafico-titulo">Novos doadores por mês</p>
                <div class="grafico-wrap"><canvas id="graficoUsuarios"></canvas></div>
            </div>
            <div class="grafico-card grafico-full">
                <p class="grafico-titulo">Arrecadação financeira por mês (R$)</p>
                <div class="grafico-wrap grafico-wrap-wide"><canvas id="graficoArrecadacao"></canvas></div>
            </div>
        </div>

        {{-- SEÇÃO: Moderação de Notícias --}}
        <section class="mod-section">
            <div class="section-label">
                <i class="fa-solid fa-newspaper"></i>
                <h2>Notícias em moderação</h2>
            </div>

            {{-- Lista notícias que aguardam aprovação --}}
            @forelse($noticiasPendentes as $noticia)
                <div class="noticia-card">
                    <div class="noticia-info">
                        <h3>{{ $noticia->titulo }}</h3>
                        <div class="ong-meta-row">
                            <span class="badge badge-pending"><i class="fa-solid fa-clock"></i> Pendente</span>
                            <span class="meta-item"><i class="fa-regular fa-calendar"></i>
                                {{ $noticia->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    {{-- Ações de Moderação (Rejeitar/Aprovar) --}}
                    <div class="noticia-actions">
                        <form method="POST" action="{{ route('admin.noticia.rejeitar', $noticia->id) }}">
                            @csrf
                            <button type="submit" class="btn-mod btn-reject"><i class="fa-solid fa-xmark"></i> Rejeitar</button>
                        </form>
                        <form method="POST" action="{{ route('admin.noticia.aprovar', $noticia->id) }}">
                            @csrf
                            <button type="submit" class="btn-mod btn-approve"><i class="fa-solid fa-check"></i> Aprovar</button>
                        </form>
                    </div>
                </div>
            @empty
                {{-- Estado vazio quando não há nada a moderar --}}
                <div class="empty-state">
                    <i class="fa-solid fa-circle-check"></i>
                    <p>Sem notícias pendentes no momento.</p>
                </div>
            @endforelse
        </section>

    </div>



    {{-- CHART.JS: Scripts para renderização dos gráficos --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Injeção de dados vindos do Controller (Convertidos para JSON para uso no JS)
        const ongsLabels = @json($ongsPorMes->pluck('mes'));
        const ongsData = @json($ongsPorMes->pluck('total'));
        const usuariosLabels = @json($usuariosPorMes->pluck('mes'));
        const usuariosData = @json($usuariosPorMes->pluck('total'));
        const arrecadacaoLabels = @json($arrecadadoPorMes->pluck('mes'));
        const arrecadacaoData = @json($arrecadadoPorMes->pluck('total'));


        // Configurações globais dos gráficos para manter a consistência visual
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1,
                        callback: value => Number.isInteger(value) ? value : null
                    }
                }
            }
        };

        // Renderização do Gráfico de ONGs (Barras)
        new Chart(document.getElementById('graficoOngs'), {
            type: 'bar',
            data: {
                labels: ongsLabels,
                datasets: [{
                    data: ongsData,
                    backgroundColor: 'rgba(0,86,179,0.12)',
                    borderColor: '#0056b3',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: defaultOptions
        });

        // Renderização do Gráfico de Usuários (Linha)
        new Chart(document.getElementById('graficoUsuarios'), {
            type: 'line',
            data: {
                labels: usuariosLabels,
                datasets: [{
                    data: usuariosData,
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22,163,74,0.08)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#16a34a',
                }]
            },
            options: defaultOptions
        });


        // Renderização do Gráfico de Arrecadação (Barras com formatação monetária)
        new Chart(document.getElementById('graficoArrecadacao'), {
            type: 'bar',
            data: {
                labels: arrecadacaoLabels,
                datasets: [{
                    data: arrecadacaoData,
                    backgroundColor: 'rgba(5,150,105,0.12)',
                    borderColor: '#059669',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => Number.isInteger(value) ? 'R$ ' + value.toLocaleString('pt-BR') : null
                        }
                    }
                }
            }
        });
    </script>

    <style>
        /* IMPORTAÇÃO DE FONTES: Estilo moderno e legível */
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap');

        /* DEFINIÇÃO DE VARIÁVEIS CSS: Facilita a alteração de cores globalmente */
        :root {
            --primary: #0056b3;
            --primary-dark: #003d82;
            --success: #16a34a;
            --success-bg: #f0fdf4;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --warning: #d97706;
            --warning-bg: #fffbeb;
            --emerald: #059669;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 4px 16px rgba(0, 0, 0, 0.04);
            --shadow-hover: 0 4px 12px rgba(0, 0, 0, 0.08), 0 12px 32px rgba(0, 0, 0, 0.06);
        }

        /* CORREÇÃO DO SCROLL HORIZONTAL */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        .dashboard-wrap {
            font-family: 'DM Sans', sans-serif;
            width: 100%;
            max-width: 100%;
            padding: 20px 24px 60px;
            color: var(--text);
            overflow-x: hidden;
        }

        /* HEADER */
        .dash-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .dash-eyebrow {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--primary);
            display: block;
            margin-bottom: 2px;
        }

        .dash-title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .dash-counters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .counter-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .counter-pill i {
            font-size: 16px;
        }

        .counter-pill strong {
            display: block;
            font-size: 17px;
            font-weight: 700;
            line-height: 1;
        }

        .counter-pill span {
            font-size: 11px;
            color: var(--muted);
        }

        .counter-ong i {
            color: var(--primary);
        }

        .counter-news i {
            color: var(--warning);
        }

        .counter-money i {
            color: var(--emerald);
        }

        .counter-box i {
            color: #9333ea;
        }

        /* RESUMO */
        .resumo-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 12px;
        }

        .resumo-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .resumo-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .icon-blue {
            background: #eff6ff;
            color: var(--primary);
        }

        .icon-green {
            background: var(--success-bg);
            color: var(--success);
        }

        .icon-emerald {
            background: #ecfdf5;
            color: var(--emerald);
        }

        .icon-yellow {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .resumo-label {
            display: block;
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 2px;
        }

        .resumo-valor {
            font-size: 17px;
            font-weight: 700;
            line-height: 1;
        }

        /* DESTAQUE */
        .destaque-card {
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 12px;
        }

        .destaque-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: #f59e0b;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .destaque-info {
            flex: 1;
            min-width: 0;
        }

        .destaque-label {
            display: block;
            font-size: 10px;
            color: var(--warning);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 1px;
        }

        .destaque-nome {
            display: block;
            font-size: 14px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .destaque-sub {
            font-size: 12px;
            color: var(--muted);
        }

        .destaque-valor {
            font-size: 17px;
            font-weight: 700;
            color: var(--emerald);
            white-space: nowrap;
        }

        /* GRÁFICOS */
        .graficos-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 28px;
        }

        .grafico-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .grafico-full {
            grid-column: 1 / -1;
        }

        .grafico-titulo {
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 10px;
        }

        .grafico-wrap {
            position: relative;
            height: 160px;
        }

        .grafico-wrap-wide {
            height: 140px;
        }

        /* SECTION */
        .mod-section {
            margin-bottom: 32px;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border);
        }

        .section-label i {
            color: var(--primary);
            font-size: 14px;
        }

        .section-label h2 {
            font-size: 14px;
            font-weight: 700;
            flex: 1;
            margin: 0;
        }

        /* NOTICIA */
        .noticia-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 13px 16px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .noticia-info h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .ong-meta-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .meta-item {
            font-size: 12px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-pending {
            background: var(--warning-bg);
            color: var(--warning);
            border: 1px solid #fde68a;
        }

        .noticia-actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn-mod {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-rfadius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: transform 0.2s, background 0.2s;
        }

        .btn-approve {
            background: var(--success);
            color: white;
        }

        .btn-approve:hover {
            background: #15803d;
            transform: translateY(-1px);
        }

        .btn-reject {
            background: var(--surface);
            color: var(--danger);
            border: 1.5px solid #fca5a5;
        }

        .btn-reject:hover {
            background: var(--danger-bg);
            border-color: var(--danger);
            transform: translateY(-1px);
        }

        /* EMPTY */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 36px;
            color: var(--muted);
            background: var(--surface);
            border: 1px dashed var(--border);
            border-radius: 12px;
            text-align: center;
        }

        .empty-state i {
            font-size: 22px;
            color: var(--success);
        }

        .empty-state p {
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 900px) {
            .resumo-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .dashboard-wrap {
                padding: 16px 12px 40px;
            }

            .resumo-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .graficos-grid {
                grid-template-columns: 1fr;
            }

            .grafico-full {
                grid-column: 1;
            }

            .dash-counters {
                gap: 6px;
            }
        }

        /* NAVEGAÇÃO RÁPIDA */
        .nav-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .nav-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: var(--text);
            box-shadow: var(--shadow);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .nav-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        .nav-card strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
        }

        .nav-card span {
            font-size: 12px;
            color: var(--muted);
        }

        .nav-card>div:nth-child(2) {
            flex: 1;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .nav-arrow {
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .nav-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection