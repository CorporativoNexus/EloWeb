@extends('layouts.admin')

@section('page-title', 'Mapa Geral Das ONGs')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

<div class="mapa-page">

    {{-- HEADER --}}
    <div class="mapa-header">
        <div>
            <span class="eyebrow">Visualização geográfica</span>
            <h1 class="page-title">Distribuição de ONGs <em>pelo Brasil</em></h1>
            <p class="page-sub">Organizações cadastradas por estado — clique num estado para detalhes.</p>
        </div>
        <div class="header-stat" id="stat-total">
            <span class="stat-num">—</span>
            <span class="stat-label">ONGs cadastradas</span>
        </div>
    </div>

    {{-- BODY: mapa + ranking --}}
    <div class="mapa-body">

        {{-- MAPA --}}
        <div class="mapa-card">
            <div class="legenda">
                <span class="leg-title">Quantidade</span>
                <div class="leg-items">
                    <span class="leg-item"><i style="background:#EEF2F7"></i>0</span>
                    <span class="leg-item"><i style="background:#C8E6D4"></i>1–5</span>
                    <span class="leg-item"><i style="background:#52B788"></i>6–15</span>
                    <span class="leg-item"><i style="background:#1B6B45"></i>16+</span>
                </div>
            </div>
            <div id="mapa-brasil"></div>

            {{-- TOOLTIP FLUTUANTE --}}
            <div id="tooltip-estado" class="tooltip-estado hidden">
                <div class="tt-header">
                    <span id="tt-sigla" class="tt-sigla"></span>
                    <span id="tt-nome" class="tt-nome"></span>
                </div>
                <div class="tt-body">
                    <span id="tt-total" class="tt-total"></span>
                    <a id="tt-link" class="tt-btn" href="#">Ver ONGs →</a>
                </div>
            </div>
        </div>

        {{-- RANKING --}}
        <aside class="ranking-panel">
            <div class="ranking-header">
                <h2 class="ranking-title">Ranking por estado</h2>
                <span class="ranking-sub">Top estados com mais ONGs</span>
            </div>
            <ol class="ranking-list" id="ranking-list">
                <li class="ranking-skeleton"></li>
                <li class="ranking-skeleton"></li>
                <li class="ranking-skeleton"></li>
                <li class="ranking-skeleton"></li>
                <li class="ranking-skeleton"></li>
            </ol>
        </aside>

    </div>
</div>

{{-- TOOLTIP posicionamento global --}}
<script>
document.addEventListener('DOMContentLoaded', async () => {

    const mapaEl = document.getElementById('mapa-brasil');
    const tooltip = document.getElementById('tooltip-estado');

    const map = L.map('mapa-brasil', {
        zoomControl: false,
        scrollWheelZoom: false,
        attributionControl: false,
        dragging: false,
        doubleClickZoom: false,
        boxZoom: false,
        keyboard: false,
        tap: false,
        touchZoom: false
    });

    const [geojson, totais] = await Promise.all([
        fetch('/geojson/brasil-estados.json').then(r => r.json()),
        fetch('{{ route("admin.ongs-por-estado") }}').then(r => r.json()),
    ]);

    // Stat total
    const total = Object.values(totais).reduce((a, b) => a + b, 0);
    document.querySelector('#stat-total .stat-num').textContent = total;

    // Ranking
    const ranking = Object.entries(totais)
        .filter(([, v]) => v > 0)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 10);

    const maxVal = ranking[0]?.[1] || 1;
    const list = document.getElementById('ranking-list');
    list.innerHTML = '';

    ranking.forEach(([sigla, qty], i) => {
        const pct = Math.round((qty / maxVal) * 100);
        const li = document.createElement('li');
        li.className = 'ranking-item';
        li.innerHTML = `
            <span class="rank-pos">${i + 1}</span>
            <div class="rank-info">
                <div class="rank-top">
                    <span class="rank-sigla">${sigla}</span>
                    <span class="rank-qty">${qty}</span>
                </div>
                <div class="rank-bar-bg">
                    <div class="rank-bar" style="width:${pct}%"></div>
                </div>
            </div>
        `;
        li.style.animationDelay = `${i * 60}ms`;
        list.appendChild(li);
    });

    // Cores
    function cor(n) {
        if (!n) return '#EEF2F7';
        if (n <= 5) return '#C8E6D4';
        if (n <= 15) return '#52B788';
        return '#1B6B45';
    }

    function textCor(n) {
        return n > 5 ? '#fff' : '#2d4a3e';
    }

    let ativo = null;

    const geo = L.geoJSON(geojson, {
        style(feature) {
            const n = totais[feature.properties.sigla] ?? 0;
            return {
                fillColor: cor(n),
                color: '#fff',
                weight: 1,
                opacity: 1,
                fillOpacity: 1
            };
        },
        onEachFeature(feature, layer) {
            const sigla = feature.properties.sigla;
            const n = totais[sigla] ?? 0;

            // Sigla label
            const center = layer.getBounds().getCenter();
            L.marker(center, {
                icon: L.divIcon({
                    className: '',
                    html: `<span class="s-label" style="color:${textCor(n)}">${sigla}</span>`,
                    iconSize: [32, 16],
                    iconAnchor: [16, 8]
                }),
                interactive: false
            }).addTo(map);

            layer.on({
                mouseover(e) {
                    if (ativo !== layer) {
                        layer.setStyle({ weight: 2, color: '#3D7A5F', fillOpacity: 0.85 });
                    }
                },
                mouseout(e) {
                    if (ativo !== layer) {
                        geo.resetStyle(layer);
                    }
                },
                click(e) {
                    if (ativo && ativo !== layer) geo.resetStyle(ativo);
                    ativo = layer;
                    layer.setStyle({ weight: 2.5, color: '#1B6B45', fillOpacity: 1 });

                    // Posicionar tooltip
                    const rect = mapaEl.getBoundingClientRect();
                    const pt = e.containerPoint;

                    document.getElementById('tt-sigla').textContent = sigla;
                    document.getElementById('tt-nome').textContent = feature.properties.name;
                    document.getElementById('tt-total').textContent = n === 0 ? 'Nenhuma ONG' : `${n} ONG${n > 1 ? 's' : ''}`;
                    document.getElementById('tt-link').href = `/admin/ongs?estado=${sigla}`;

                    // Posicionar relativo ao container
                    let left = pt.x + 14;
                    let top = pt.y - 20;

                    tooltip.classList.remove('hidden');

                    const tw = tooltip.offsetWidth || 200;
                    const th = tooltip.offsetHeight || 80;
                    const mw = mapaEl.offsetWidth;
                    const mh = mapaEl.offsetHeight;

                    if (left + tw > mw - 10) left = pt.x - tw - 14;
                    if (top + th > mh - 10) top = mh - th - 10;
                    if (top < 5) top = 5;

                    tooltip.style.left = left + 'px';
                    tooltip.style.top = top + 'px';
                }
            });
        }
    }).addTo(map);

    // Fechar tooltip ao clicar fora
    mapaEl.addEventListener('click', (e) => {
        if (!e.target.closest('.leaflet-interactive')) {
            tooltip.classList.add('hidden');
            if (ativo) { geo.resetStyle(ativo); ativo = null; }
        }
    });

    const bounds = geo.getBounds();
    map.fitBounds(bounds, { padding: [16, 16] });
    map.setMaxBounds(bounds);
});
</script>

<style>
/* ─── RESET / BASE ─── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.mapa-page {
    font-family: 'DM Sans', sans-serif;
    background: #F7F9FC;
    min-height: calc(100vh - 64px);
    padding: 28px 32px 40px;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* ─── HEADER ─── */
.mapa-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
}

.eyebrow {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: #52B788;
    display: block;
    margin-bottom: 4px;
}

.page-title {
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #1A2535;
    line-height: 1.1;
    font-weight: 400;
}

.page-title em {
    color: #52B788;
    font-style: normal;
}

.page-sub {
    font-size: 13.5px;
    color: #7A8CA0;
    margin-top: 5px;
}

.header-stat {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 2px;
    flex-shrink: 0;
}

.stat-num {
    font-family: 'DM Serif Display', serif;
    font-size: 38px;
    color: #1A2535;
    line-height: 1;
}

.stat-label {
    font-size: 12px;
    color: #7A8CA0;
    font-weight: 500;
}

/* ─── BODY ─── */
.mapa-body {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 20px;
    flex: 1;
    min-height: 0;
}

/* ─── MAPA CARD ─── */
.mapa-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E8EDF4;
    padding: 20px 20px 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    box-shadow: 0 2px 12px rgba(30,50,80,.05);
    position: relative;
    overflow: hidden;
}

#mapa-brasil {
    flex: 1;
    min-height: 480px;
    border-radius: 10px;
    background: #F7F9FC;
}

/* Leaflet clean */
.leaflet-container { background: transparent !important; }
.leaflet-tile-pane { display: none; }

/* Sigla labels */
.s-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .3px;
    white-space: nowrap;
    pointer-events: none;
    text-shadow: 0 1px 3px rgba(255,255,255,.6);
}

/* ─── LEGENDA ─── */
.legenda {
    display: flex;
    align-items: center;
    gap: 14px;
}

.leg-title {
    font-size: 11px;
    font-weight: 600;
    color: #9AACBE;
    letter-spacing: .5px;
}

.leg-items {
    display: flex;
    gap: 10px;
}

.leg-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #6B7F96;
}

.leg-item i {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 3px;
    border: 1px solid rgba(0,0,0,.07);
}

/* ─── TOOLTIP FLUTUANTE ─── */
.tooltip-estado {
    position: absolute;
    z-index: 1000;
    background: #fff;
    border: 1px solid #E3EAF2;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 8px 28px rgba(30,50,80,.13);
    min-width: 180px;
    pointer-events: auto;
    transition: opacity .15s ease;
}

.tooltip-estado.hidden {
    opacity: 0;
    pointer-events: none;
}

.tt-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.tt-sigla {
    background: #1B6B45;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 6px;
    letter-spacing: .5px;
}

.tt-nome {
    font-size: 13px;
    font-weight: 600;
    color: #1A2535;
}

.tt-body {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.tt-total {
    font-size: 12.5px;
    color: #5A7085;
}

.tt-btn {
    font-size: 12px;
    font-weight: 600;
    color: #1B6B45;
    text-decoration: none;
    background: #EBF7F2;
    padding: 5px 10px;
    border-radius: 8px;
    transition: background .15s;
    white-space: nowrap;
}

.tt-btn:hover {
    background: #C8E6D4;
}

/* ─── RANKING PANEL ─── */
.ranking-panel {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E8EDF4;
    padding: 20px 18px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    box-shadow: 0 2px 12px rgba(30,50,80,.05);
    overflow-y: auto;
}

.ranking-title {
    font-family: 'DM Serif Display', serif;
    font-size: 18px;
    color: #1A2535;
    font-weight: 400;
}

.ranking-sub {
    font-size: 12px;
    color: #9AACBE;
    display: block;
    margin-top: 2px;
}

.ranking-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 14px;
    flex: 1;
}

.ranking-item {
    display: flex;
    align-items: center;
    gap: 10px;
    animation: fadeUp .35s ease both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.rank-pos {
    font-size: 11px;
    font-weight: 700;
    color: #BCC9D8;
    width: 18px;
    text-align: right;
    flex-shrink: 0;
}

.rank-info {
    flex: 1;
    min-width: 0;
}

.rank-top {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 4px;
}

.rank-sigla {
    font-size: 13px;
    font-weight: 700;
    color: #1A2535;
}

.rank-qty {
    font-size: 12px;
    font-weight: 600;
    color: #52B788;
}

.rank-bar-bg {
    height: 4px;
    background: #EEF2F7;
    border-radius: 99px;
    overflow: hidden;
}

.rank-bar {
    height: 100%;
    background: linear-gradient(90deg, #52B788, #1B6B45);
    border-radius: 99px;
    transition: width .6s cubic-bezier(.16,1,.3,1);
}

/* Skeletons */
.ranking-skeleton {
    height: 34px;
    background: linear-gradient(90deg, #F0F4F8 25%, #E5ECF3 50%, #F0F4F8 75%);
    background-size: 200% 100%;
    animation: shimmer 1.3s infinite;
    border-radius: 8px;
}

@keyframes shimmer {
    0%   { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* ─── RESPONSIVE ─── */
@media (max-width: 900px) {
    .mapa-body { grid-template-columns: 1fr; }
    .ranking-panel { max-height: 300px; }
}
</style>

@endsection