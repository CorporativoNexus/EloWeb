@extends('layouts.admin')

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

       
        {{-- DESTAQUE: ONG com maior performance financeira --}}
        @if($ongMaisArrecadou)
            <div class="destaque-card">
                <div class="destaque-icon"><i class="fa-solid fa-trophy"></i></div>
                <div class="destaque-info">
                    <span class="destaque-label">ONG que mais arrecadou</span>
                    <strong class="destaque-nome">{{ $ongMaisArrecadou->nome_ong }}</strong>
                    <span class="destaque-sub">{{ $ongMaisArrecadou->area_atuacao }} · {{ $ongMaisArrecadou->cidade }}, {{ $ongMaisArrecadou->estado }}</span>
                </div>
                <div class="destaque-valor">R$ {{ number_format($ongMaisArrecadou->total_arrecadado, 2, ',', '.') }}</div>
            </div>
        @endif

        {{-- GRÁFICOS com controles independentes por card --}}
        <div class="graficos-grid">

            {{-- Gráfico 1: ONGs --}}
            <div class="grafico-card">
                <div class="grafico-header">
                    <p class="grafico-titulo">ONGs aprovadas por mês</p>
                    <div class="grafico-controls">
                        <select class="grafico-year" data-chart="ongs" aria-label="Selecionar ano"></select>
                        <div class="slider-wrap">
                            <span class="slider-de">Jan</span>
                            <input type="range" class="grafico-slider" data-chart="ongs" min="1" max="12" value="12" aria-label="Mês final">
                            <span class="slider-ate slider-current" data-chart="ongs">Dez</span>
                        </div>
                    </div>
                </div>
                <div class="grafico-wrap"><canvas id="graficoOngs"></canvas></div>
            </div>

            {{-- Gráfico 2: Usuários --}}
            <div class="grafico-card">
                <div class="grafico-header">
                    <p class="grafico-titulo">Novos doadores por mês</p>
                    <div class="grafico-controls">
                        <select class="grafico-year" data-chart="usuarios" aria-label="Selecionar ano"></select>
                        <div class="slider-wrap">
                            <span class="slider-de">Jan</span>
                            <input type="range" class="grafico-slider" data-chart="usuarios" min="1" max="12" value="12" aria-label="Mês final">
                            <span class="slider-ate slider-current" data-chart="usuarios">Dez</span>
                        </div>
                    </div>
                </div>
                <div class="grafico-wrap"><canvas id="graficoUsuarios"></canvas></div>
            </div>

            {{-- Gráfico 3: Arrecadação (full width) --}}
            <div class="grafico-card grafico-full">
                <div class="grafico-header">
                    <p class="grafico-titulo">Arrecadação financeira por mês (R$)</p>
                    <div class="grafico-controls">
                        <select class="grafico-year" data-chart="arrecadacao" aria-label="Selecionar ano"></select>
                        <div class="slider-wrap">
                            <span class="slider-de">Jan</span>
                            <input type="range" class="grafico-slider" data-chart="arrecadacao" min="1" max="12" value="12" aria-label="Mês final">
                            <span class="slider-ate slider-current" data-chart="arrecadacao">Dez</span>
                        </div>
                    </div>
                </div>
                <div class="grafico-wrap grafico-wrap-wide"><canvas id="graficoArrecadacao"></canvas></div>
            </div>

        </div>

        {{-- SEÇÃO: Moderação de Notícias --}}
        <!--<section class="mod-section">
            <div class="section-label">
                <i class="fa-solid fa-newspaper"></i>
                <h2>Notícias em moderação</h2>
            </div>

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
                <div class="empty-state">
                    <i class="fa-solid fa-circle-check"></i>
                    <p>Sem notícias pendentes no momento.</p>
                </div>
            @endforelse
        </section>-->

    </div>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ─── DADOS DO CONTROLLER ────────────────────────────────────────────────────
        const mesesOngsRaw        = @json($ongsPorMes->pluck('mes'));
        const dadosOngs           = @json($ongsPorMes->pluck('total'));
        const mesesUsuariosRaw    = @json($usuariosPorMes->pluck('mes'));
        const dadosUsuarios       = @json($usuariosPorMes->pluck('total'));
        const mesesArrecadacaoRaw = @json($arrecadadoPorMes->pluck('mes'));
        const dadosArrecadacao    = @json($arrecadadoPorMes->pluck('total'));

        // ─── NORMALIZA DATAS PARA MM/YYYY ──────────────────────────────────────────
        // Aceita qualquer formato: "2024-05-17 14:42:26", "2024-05", "05/2024"
        function normalizarMes(raw) {
            if (!raw) return '';
            if (/^\d{2}\/\d{4}$/.test(raw)) return raw; // já está MM/YYYY
            const partes = raw.split(/[-T\s:]/);
            const ano    = partes[0];
            const mes    = (partes[1] || '01').padStart(2, '0');
            return `${mes}/${ano}`;
        }

        const mesesOngs        = mesesOngsRaw.map(normalizarMes);
        const mesesUsuarios    = mesesUsuariosRaw.map(normalizarMes);
        const mesesArrecadacao = mesesArrecadacaoRaw.map(normalizarMes);

        // ─── GERA TODOS OS MESES DESDE 2024-01 ATÉ HOJE ────────────────────────────
        function gerarMesesCompletos(inicio = '2024-01') {
            const start = new Date(inicio + '-01');
            const end   = new Date();
            const meses = [];
            while (start <= end) {
                const mes = String(start.getMonth() + 1).padStart(2, '0');
                const ano = start.getFullYear();
                meses.push(`${mes}/${ano}`);
                start.setMonth(start.getMonth() + 1);
            }
            return meses;
        }

        const todosMeses = gerarMesesCompletos('2024-01');

        // Preenche meses sem dados com zero
        function preencherComZeros(todos, originais, dados) {
            return todos.map(m => {
                const i = originais.indexOf(m);
                return i !== -1 ? dados[i] : 0;
            });
        }

        const dadosOngsCompletos        = preencherComZeros(todosMeses, mesesOngs,        dadosOngs);
        const dadosUsuariosCompletos     = preencherComZeros(todosMeses, mesesUsuarios,    dadosUsuarios);
        const dadosArrecadacaoCompletos  = preencherComZeros(todosMeses, mesesArrecadacao, dadosArrecadacao);

        // ─── NOMES DOS MESES ────────────────────────────────────────────────────────
        const mesesNomes = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];

        // ─── ANOS DISPONÍVEIS ───────────────────────────────────────────────────────
        const anosDisponiveis = [...new Set(todosMeses.map(m => m.split('/')[1]))];
        const anoAtual        = String(new Date().getFullYear());
        const mesAtual        = new Date().getMonth() + 1; // 1-12

        // ─── INSTÂNCIAS DOS GRÁFICOS ────────────────────────────────────────────────
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        };

        const graficoOngs = new Chart(document.getElementById('graficoOngs'), {
            type: 'bar',
            data: { labels: [], datasets: [{ data: [], backgroundColor: 'rgba(0,86,179,0.12)', borderColor: '#0056b3', borderWidth: 2, borderRadius: 6 }] },
            options: defaultOptions
        });

        const graficoUsuarios = new Chart(document.getElementById('graficoUsuarios'), {
            type: 'line',
            data: { labels: [], datasets: [{ data: [], borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.08)', borderWidth: 2, tension: 0.4, fill: true, pointBackgroundColor: '#16a34a' }] },
            options: defaultOptions
        });

        const graficoArrecadacao = new Chart(document.getElementById('graficoArrecadacao'), {
            type: 'bar',
            data: { labels: [], datasets: [{ data: [], backgroundColor: 'rgba(5,150,105,0.12)', borderColor: '#059669', borderWidth: 2, borderRadius: 6 }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => 'R$ ' + v.toLocaleString('pt-BR') } } }
            }
        });

        // ─── MAPA: chartId → instância e dados ─────────────────────────────────────
        const chartMap = {
            ongs:        { chart: graficoOngs,        dados: dadosOngsCompletos },
            usuarios:    { chart: graficoUsuarios,    dados: dadosUsuariosCompletos },
            arrecadacao: { chart: graficoArrecadacao, dados: dadosArrecadacaoCompletos },
        };

        // ─── PREENCHE OS SELECTS DE ANO ─────────────────────────────────────────────
        document.querySelectorAll('.grafico-year').forEach(sel => {
            const id = sel.dataset.chart;
            anosDisponiveis.forEach(ano => {
                const opt = document.createElement('option');
                opt.value    = ano;
                opt.textContent = ano;
                if (ano === anoAtual) opt.selected = true;
                sel.appendChild(opt);
            });
            inicializarSlider(id);
        });

        // ─── INICIALIZA SLIDER CONFORME O ANO SELECIONADO ──────────────────────────
        function inicializarSlider(id) {
            const yearSel = document.querySelector(`.grafico-year[data-chart="${id}"]`);
            const slider  = document.querySelector(`.grafico-slider[data-chart="${id}"]`);
            const ano     = yearSel.value;

            // Se for o ano atual, o max é o mês atual; senão, 12
            const maxMes = (ano === anoAtual) ? mesAtual : 12;
            slider.max   = maxMes;
            slider.value = maxMes;

            atualizarLabel(id, maxMes);
            atualizarGrafico(id);
        }

        // ─── ATUALIZA LABEL DO SLIDER ───────────────────────────────────────────────
        function atualizarLabel(id, mesNum) {
            const label = document.querySelector(`.slider-current[data-chart="${id}"]`);
            if (label) label.textContent = mesesNomes[mesNum - 1];
        }

        // ─── ATUALIZA O GRÁFICO COM O FILTRO ATUAL ─────────────────────────────────
        function atualizarGrafico(id) {
            const yearSel = document.querySelector(`.grafico-year[data-chart="${id}"]`);
            const slider  = document.querySelector(`.grafico-slider[data-chart="${id}"]`);
            const ano     = yearSel.value;
            const mesFim  = parseInt(slider.value);

            const labels = [];
            const dados  = [];

            todosMeses.forEach((m, i) => {
                const [mes, a] = m.split('/');
                if (a === ano && parseInt(mes) <= mesFim) {
                    labels.push(mesesNomes[parseInt(mes) - 1]); // Ex: "Mar" em vez de "03/2025"
                    dados.push(chartMap[id].dados[i]);
                }
            });

            const chart = chartMap[id].chart;
            chart.data.labels            = labels;
            chart.data.datasets[0].data  = dados;
            chart.update('active');
        }

        // ─── EVENT LISTENERS ────────────────────────────────────────────────────────
        document.querySelectorAll('.grafico-year').forEach(sel => {
            sel.addEventListener('change', () => inicializarSlider(sel.dataset.chart));
        });

        document.querySelectorAll('.grafico-slider').forEach(slider => {
            slider.addEventListener('input', () => {
                const id  = slider.dataset.chart;
                const mes = parseInt(slider.value);
                atualizarLabel(id, mes);
                atualizarGrafico(id);
            });
        });
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap');

        :root {
            --primary:      #0056b3;
            --primary-dark: #003d82;
            --success:      #16a34a;
            --success-bg:   #f0fdf4;
            --danger:       #dc2626;
            --danger-bg:    #fef2f2;
            --warning:      #d97706;
            --warning-bg:   #fffbeb;
            --emerald:      #059669;
            --surface:      #ffffff;
            --surface-2:    #f8fafc;
            --border:       #e2e8f0;
            --text:         #0f172a;
            --muted:        #64748b;
            --shadow:       0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
            --shadow-hover: 0 4px 12px rgba(0,0,0,0.08), 0 12px 32px rgba(0,0,0,0.06);
            --radius:       12px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        .dashboard-wrap {
            font-family: 'DM Sans', sans-serif;
            width: 100%;
            max-width: 100%;
            padding: 20px 24px 60px;
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── HEADER ──────────────────────────────────────────── */
        .dash-header        { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
        .dash-eyebrow       { font-size: 12px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--primary); display: block; margin-bottom: 2px; }
        .dash-title         { font-size: 22px; font-weight: 700; letter-spacing: -.5px; margin: 0; }
        .dash-counters      { display: flex; gap: 8px; flex-wrap: wrap; }

        .counter-pill       { display: flex; align-items: center; gap: 9px; padding: 9px 13px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface); box-shadow: var(--shadow); }
        .counter-pill i     { font-size: 16px; }
        .counter-pill strong{ display: block; font-size: 17px; font-weight: 700; line-height: 1; }
        .counter-pill span  { font-size: 11px; color: var(--muted); }
        .counter-ong i      { color: var(--primary); }
        .counter-news i     { color: var(--warning); }
        .counter-money i    { color: var(--emerald); }
        .counter-box i      { color: #9333ea; }

        /* ── RESUMO ──────────────────────────────────────────── */
        .resumo-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 12px; }
        .resumo-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px 16px; display: flex; align-items: center; gap: 12px; box-shadow: var(--shadow); min-width: 0; }

        .resumo-icon { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .icon-blue   { background: #eff6ff; color: var(--primary); }
        .icon-green  { background: var(--success-bg); color: var(--success); }
        .icon-emerald{ background: #ecfdf5; color: var(--emerald); }
        .icon-yellow { background: var(--warning-bg); color: var(--warning); }

        .resumo-label{ display: block; font-size: 11px; color: var(--muted); font-weight: 500; margin-bottom: 2px; }
        .resumo-valor{ font-size: 17px; font-weight: 700; line-height: 1; }

        /* ── DESTAQUE ────────────────────────────────────────── */
        .destaque-card  { background: linear-gradient(135deg,#fffbeb,#fef3c7); border: 1px solid #fde68a; border-radius: var(--radius); padding: 13px 16px; display: flex; align-items: center; gap: 13px; margin-bottom: 12px; }
        .destaque-icon  { width: 38px; height: 38px; border-radius: 9px; background: #f59e0b; color: white; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
        .destaque-info  { flex: 1; min-width: 0; }
        .destaque-label { display: block; font-size: 10px; color: var(--warning); font-weight: 600; text-transform: uppercase; letter-spacing: .07em; margin-bottom: 1px; }
        .destaque-nome  { display: block; font-size: 14px; font-weight: 700; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .destaque-sub   { font-size: 12px; color: var(--muted); }
        .destaque-valor { font-size: 17px; font-weight: 700; color: var(--emerald); white-space: nowrap; }

        /* ── GRÁFICOS ────────────────────────────────────────── */
        .graficos-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 28px; }
        .grafico-card   { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px 16px; box-shadow: var(--shadow); min-width: 0; }
        .grafico-full   { grid-column: 1 / -1; }

        /* Cabeçalho do gráfico com título + controles */
        .grafico-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .grafico-titulo {
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .07em;
            margin: 0;
            white-space: nowrap;
        }

        /* Controles do gráfico: select de ano + slider */
        .grafico-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .grafico-year {
            padding: 4px 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface-2);
            cursor: pointer;
            outline: none;
            transition: border-color .15s;
        }
        .grafico-year:focus { border-color: var(--primary); }

        /* Wrapper do slider com labels de mês */
        .slider-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .slider-de,
        .slider-ate {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            min-width: 26px;
            text-align: center;
        }

        .slider-ate { color: var(--primary); }

        /* Estilo do range input */
        .grafico-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 90px;
            height: 4px;
            border-radius: 99px;
            background: var(--border);
            outline: none;
            cursor: pointer;
            transition: background .2s;
        }
        .grafico-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid white;
            box-shadow: 0 0 0 1px var(--primary);
            cursor: pointer;
            transition: transform .15s;
        }
        .grafico-slider::-webkit-slider-thumb:hover { transform: scale(1.2); }
        .grafico-slider::-moz-range-thumb {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid white;
            box-shadow: 0 0 0 1px var(--primary);
            cursor: pointer;
        }

        .grafico-wrap       { position: relative; height: 160px; }
        .grafico-wrap-wide  { height: 140px; }

        /* ── NAV ─────────────────────────────────────────────── */
        .nav-grid       { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        .nav-card       { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px 16px; display: flex; align-items: center; gap: 14px; text-decoration: none; color: var(--text); box-shadow: var(--shadow); transition: box-shadow .2s, transform .2s; }
        .nav-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
        .nav-card strong{ display: block; font-size: 14px; font-weight: 700; }
        .nav-card span  { font-size: 12px; color: var(--muted); }
        .nav-card > div:nth-child(2) { flex: 1; }
        .nav-icon       { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
        .nav-arrow      { color: var(--muted); font-size: 13px; }

        /* ── MODERAÇÃO ───────────────────────────────────────── */
        .mod-section    { margin-bottom: 32px; }
        .section-label  { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 2px solid var(--border); }
        .section-label i{ color: var(--primary); font-size: 14px; }
        .section-label h2{ font-size: 14px; font-weight: 700; flex: 1; margin: 0; }

        .noticia-card   { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; box-shadow: var(--shadow); padding: 13px 16px; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .noticia-info h3{ font-size: 14px; font-weight: 600; margin-bottom: 5px; }
        .ong-meta-row   { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .meta-item      { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 4px; }

        .badge          { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-pending  { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }

        .noticia-actions{ display: flex; gap: 8px; flex-shrink: 0; }

        .btn-mod        { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: transform .2s, background .2s; }
        .btn-approve    { background: var(--success); color: white; }
        .btn-approve:hover { background: #15803d; transform: translateY(-1px); }
        .btn-reject     { background: var(--surface); color: var(--danger); border: 1.5px solid #fca5a5; }
        .btn-reject:hover { background: var(--danger-bg); border-color: var(--danger); transform: translateY(-1px); }

        /* ── EMPTY STATE ─────────────────────────────────────── */
        .empty-state    { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 36px; color: var(--muted); background: var(--surface); border: 1px dashed var(--border); border-radius: var(--radius); text-align: center; }
        .empty-state i  { font-size: 22px; color: var(--success); }
        .empty-state p  { font-size: 14px; font-weight: 500; }

        /* ── RESPONSIVO ──────────────────────────────────────── */
        @media (max-width: 900px) {
            .resumo-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .dashboard-wrap { padding: 16px 12px 40px; }
            .resumo-grid    { grid-template-columns: repeat(2, 1fr); }
            .graficos-grid  { grid-template-columns: 1fr; }
            .grafico-full   { grid-column: 1; }
            .nav-grid       { grid-template-columns: 1fr; }
            .dash-counters  { gap: 6px; }
            .grafico-header { flex-direction: column; align-items: flex-start; }
            .grafico-slider { width: 110px; }
        }
    </style>
@endsection