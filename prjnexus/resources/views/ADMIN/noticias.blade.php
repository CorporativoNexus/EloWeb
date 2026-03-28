@extends('layouts.admin')

@section('page-title', 'Gerenciar Notícias')

@section('content')
<div class="dashboard-wrap">

    <header class="dash-header">
        <div>
            <h1 class="dash-title">Gerenciar Notícias</h1>
            <span class="dash-sub">{{ $noticias->count() }} notícia{{ $noticias->count() !== 1 ? 's' : '' }} encontrada{{ $noticias->count() !== 1 ? 's' : '' }}</span>
        </div>
        <div class="view-toggle">
            <button class="toggle-btn active" id="btnCards" onclick="setView('cards')">
                <i class="fa-solid fa-grip"></i>
            </button>
            <button class="toggle-btn" id="btnLista" onclick="setView('lista')">
                <i class="fa-solid fa-list"></i>
            </button>
        </div>
    </header>

    {{-- FILTROS --}}
    <form method="GET" action="{{ route('admin.noticias') }}" class="filtros-bar">
        <input type="text" name="busca" value="{{ request('busca') }}" placeholder="Buscar por título..." class="filtro-input">

        <select name="aprovacao" class="filtro-select">
            <option value="">Todos os status</option>
            <option value="pendente"  {{ request('aprovacao') === 'pendente'  ? 'selected' : '' }}>Pendentes</option>
            <option value="aprovada"  {{ request('aprovacao') === 'aprovada'  ? 'selected' : '' }}>Aprovadas</option>
        </select>

        <select name="tipo" class="filtro-select">
            <option value="">Todos os tipos</option>
            <option value="noticia"   {{ request('tipo') === 'noticia'   ? 'selected' : '' }}>Notícia</option>
            <option value="artigo"    {{ request('tipo') === 'artigo'    ? 'selected' : '' }}>Artigo</option>
            <option value="evento"    {{ request('tipo') === 'evento'    ? 'selected' : '' }}>Evento</option>
            <option value="link"      {{ request('tipo') === 'link'      ? 'selected' : '' }}>Link externo</option>
        </select>

        <select name="ordem" class="filtro-select">
            <option value="recentes" {{ ($ordem ?? 'recentes') === 'recentes' ? 'selected' : '' }}>Mais recentes</option>
            <option value="antigas"  {{ ($ordem ?? '') === 'antigas'  ? 'selected' : '' }}>Mais antigas</option>
            <option value="views"    {{ ($ordem ?? '') === 'views'    ? 'selected' : '' }}>Mais vistas</option>
        </select>

        <button type="submit" class="filtro-btn"><i class="fa-solid fa-filter"></i> Filtrar</button>

        @if(request()->hasAny(['busca', 'aprovacao', 'tipo', 'ordem']))
            <a href="{{ route('admin.noticias') }}" class="filtro-limpar">Limpar</a>
        @endif
    </form>

    {{-- VIEW: CARDS --}}
    <div id="viewCards">
        @forelse($noticias as $noticia)
            <div class="noticia-card-view">

                {{-- Thumbnail --}}
                @if($noticia->imagem)
                    <div class="noticia-thumb" style="background-image: url('{{ asset('storage/' . $noticia->imagem) }}')"></div>
                @else
                    <div class="noticia-thumb noticia-thumb-empty">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>
                @endif

                <div class="noticia-body">
                    <div class="noticia-card-header">
                        <h3>{{ $noticia->titulo }}</h3>
                        <div class="noticia-badges">
                            {{-- Tipo --}}
                            <span class="badge tipo-{{ $noticia->tipo ?? 'noticia' }}">{{ ucfirst($noticia->tipo ?? 'notícia') }}</span>
                            {{-- Aprovação --}}
                            @if($noticia->aprovacao === 'pendente')
                                <span class="badge badge-pending"><i class="fa-solid fa-clock"></i> Pendente</span>
                            @elseif($noticia->aprovacao === 'aprovada')
                                <span class="badge badge-approved"><i class="fa-solid fa-check"></i> Aprovada</span>
                            @elseif($noticia->aprovacao === 'reprovada')
                                <span class="badge badge-rejected"><i class="fa-solid fa-xmark"></i> Reprovada</span>
                            @endif
                        </div>
                    </div>

                    @if($noticia->resumo)
                        <p class="noticia-resumo">{{ Str::limit($noticia->resumo, 130) }}</p>
                    @endif

                    <div class="noticia-meta-row">
                        <span class="meta-item"><i class="fa-regular fa-calendar"></i> {{ $noticia->created_at->format('d/m/Y') }}</span>
                        @if(isset($noticia->views))
                            <span class="meta-item"><i class="fa-solid fa-eye"></i> {{ number_format($noticia->views) }} views</span>
                        @endif
                        @if($noticia->link_externo)
                            <span class="meta-item"><i class="fa-solid fa-link"></i> Link externo</span>
                        @endif
                    </div>

                    <div class="card-actions">
                        {{-- Preview/Moderação --}}
                        <button class="btn-action btn-preview"
                            onclick="abrirModalPreview(
                                '{{ addslashes($noticia->titulo) }}',
                                '{{ addslashes($noticia->resumo ?? '') }}',
                                `{{ addslashes($noticia->conteudo ?? '') }}`,
                                '{{ $noticia->tipo ?? '' }}',
                                '{{ $noticia->aprovacao }}',
                                {{ $noticia->id }}
                            )">
                            <i class="fa-solid fa-eye"></i> Ver
                        </button>

                        {{-- Aprovar/Rejeitar apenas se pendente --}}
                        @if($noticia->aprovacao === 'pendente')
                            <form method="POST" action="{{ route('admin.noticia.aprovar', $noticia->id) }}">
                                @csrf
                                <button class="btn-action btn-approve"><i class="fa-solid fa-check"></i> Aprovar</button>
                            </form>
                            <form method="POST" action="{{ route('admin.noticia.rejeitar', $noticia->id) }}">
                                @csrf
                                <button class="btn-action btn-reject"><i class="fa-solid fa-xmark"></i> Rejeitar</button>
                            </form>
                        @endif

                        <button class="btn-action btn-edit"
                            onclick="abrirModalEditar(
                                {{ $noticia->id }},
                                '{{ addslashes($noticia->titulo) }}',
                                '{{ addslashes($noticia->resumo ?? '') }}',
                                `{{ addslashes($noticia->conteudo ?? '') }}`,
                                '{{ $noticia->tipo ?? '' }}',
                                '{{ addslashes($noticia->link_externo ?? '') }}'
                            )">
                            <i class="fa-solid fa-pen"></i> Editar
                        </button>
                        <button class="btn-action btn-delete"
                            onclick="abrirModalExcluir({{ $noticia->id }}, '{{ addslashes($noticia->titulo) }}')">
                            <i class="fa-solid fa-trash"></i> Excluir
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fa-solid fa-newspaper"></i>
                <p>Nenhuma notícia encontrada com os filtros aplicados.</p>
            </div>
        @endforelse
    </div>

    {{-- VIEW: LISTA --}}
    <div id="viewLista" style="display:none;">
        <div class="lista-table">
            <div class="lista-header">
                <span>Título</span>
                <span>Tipo</span>
                <span>Views</span>
                <span>Status</span>
                <span>Data</span>
                <span>Ações</span>
            </div>
            @forelse($noticias as $noticia)
                <div class="lista-row">
                    <span class="lista-titulo">
                        @if($noticia->imagem)
                            <div class="lista-thumb" style="background-image: url('{{ asset('storage/' . $noticia->imagem) }}')"></div>
                        @else
                            <div class="lista-thumb lista-thumb-empty"><i class="fa-solid fa-newspaper"></i></div>
                        @endif
                        <strong>{{ Str::limit($noticia->titulo, 50) }}</strong>
                    </span>
                    <span class="lista-cell">
                        <span class="badge tipo-{{ $noticia->tipo ?? 'noticia' }}" style="font-size:10px;">{{ ucfirst($noticia->tipo ?? 'notícia') }}</span>
                    </span>
                    <span class="lista-cell">{{ number_format($noticia->views ?? 0) }}</span>
                    <span class="lista-cell">
                        @if($noticia->aprovacao === 'pendente')
                            <span class="badge badge-pending" style="font-size:10px;">Pendente</span>
                        @elseif($noticia->aprovacao === 'aprovada')
                            <span class="badge badge-approved" style="font-size:10px;">Aprovada</span>
                        @else
                            <span class="badge badge-rejected" style="font-size:10px;">Reprovada</span>
                        @endif
                    </span>
                    <span class="lista-cell">{{ $noticia->created_at->format('d/m/Y') }}</span>
                    <span class="lista-cell lista-acoes">
                        <button class="btn-mini btn-preview" title="Ver conteúdo"
                            onclick="abrirModalPreview('{{ addslashes($noticia->titulo) }}','{{ addslashes($noticia->resumo ?? '') }}',`{{ addslashes($noticia->conteudo ?? '') }}`,'{{ $noticia->tipo ?? '' }}','{{ $noticia->aprovacao }}',{{ $noticia->id }})">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        @if($noticia->aprovacao === 'pendente')
                            <form method="POST" action="{{ route('admin.noticia.aprovar', $noticia->id) }}">
                                @csrf
                                <button class="btn-mini btn-approve" title="Aprovar"><i class="fa-solid fa-check"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.noticia.rejeitar', $noticia->id) }}">
                                @csrf
                                <button class="btn-mini btn-reject" title="Rejeitar"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                        @endif
                        <button class="btn-mini btn-edit" title="Editar"
                            onclick="abrirModalEditar({{ $noticia->id }},'{{ addslashes($noticia->titulo) }}','{{ addslashes($noticia->resumo ?? '') }}',`{{ addslashes($noticia->conteudo ?? '') }}`,'{{ $noticia->tipo ?? '' }}','{{ addslashes($noticia->link_externo ?? '') }}')">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="btn-mini btn-delete" title="Excluir"
                            onclick="abrirModalExcluir({{ $noticia->id }}, '{{ addslashes($noticia->titulo) }}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </span>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fa-solid fa-newspaper"></i>
                    <p>Nenhuma notícia encontrada.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- ════════════════════════════════════════════════
     MODAL: PREVIEW / MODERAÇÃO
     ════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modalPreview" onclick="fecharModal('modalPreview')">
    <div class="modal modal-preview" onclick="event.stopPropagation()">
        <div class="modal-header">
            <div>
                <h3 id="preview_titulo"></h3>
                <div style="display:flex;gap:6px;margin-top:6px;" id="preview_badges"></div>
            </div>
            <button class="modal-close" onclick="fecharModal('modalPreview')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body preview-body">
            <p class="preview-resumo" id="preview_resumo"></p>
            <div class="preview-divider"></div>
            <div class="preview-conteudo" id="preview_conteudo"></div>
        </div>
        <div class="modal-footer" id="preview_footer">
            <button type="button" class="btn-modal btn-cancel" onclick="fecharModal('modalPreview')">Fechar</button>
            {{-- Botões de aprovar/rejeitar aparecem aqui via JS se status=pendente --}}
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════
     MODAL: EDITAR NOTÍCIA
     ════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modalEditar" onclick="fecharModal('modalEditar')">
    <div class="modal modal-lg" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Editar Notícia</h3>
            <button class="modal-close" onclick="fecharModal('modalEditar')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" id="formEditar">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="titulo" id="edit_titulo" class="form-input" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" id="edit_tipo" class="form-input">
                            <option value="noticia">Notícia</option>
                            <option value="artigo">Artigo</option>
                            <option value="evento">Evento</option>
                            <option value="link">Link externo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Link externo (opcional)</label>
                        <input type="url" name="link_externo" id="edit_link" class="form-input" placeholder="https://...">
                    </div>
                </div>
                <div class="form-group">
                    <label>Resumo</label>
                    <textarea name="resumo" id="edit_resumo" class="form-input form-textarea form-textarea-sm"></textarea>
                </div>
                <div class="form-group">
                    <label>Conteúdo</label>
                    <textarea name="conteudo" id="edit_conteudo" class="form-input form-textarea"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="fecharModal('modalEditar')">Cancelar</button>
                <button type="submit" class="btn-modal btn-save"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
            </div>
        </form>
    </div>
</div>

{{-- ════════════════════════════════════════════════
     MODAL: EXCLUIR NOTÍCIA
     ════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modalExcluir" onclick="fecharModal('modalExcluir')">
    <div class="modal modal-sm" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Excluir Notícia</h3>
            <button class="modal-close" onclick="fecharModal('modalExcluir')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p>Tem certeza que deseja excluir a notícia <strong id="excluir_nome"></strong>? Esta ação não pode ser desfeita.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal btn-cancel" onclick="fecharModal('modalExcluir')">Cancelar</button>
            <form method="POST" id="formExcluir">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal btn-danger"><i class="fa-solid fa-trash"></i> Excluir</button>
            </form>
        </div>
    </div>
</div>

<script>
    // ── VIEW TOGGLE ────────────────────────────────────────────────
    function setView(tipo) {
        document.getElementById('viewCards').style.display = tipo === 'cards' ? 'block' : 'none';
        document.getElementById('viewLista').style.display = tipo === 'lista' ? 'block' : 'none';
        document.getElementById('btnCards').classList.toggle('active', tipo === 'cards');
        document.getElementById('btnLista').classList.toggle('active', tipo === 'lista');
        localStorage.setItem('adminNoticiasView', tipo);
    }

    setView(localStorage.getItem('adminNoticiasView') || 'cards');

    // ── MODAL HELPERS ──────────────────────────────────────────────
    function fecharModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') ['modalPreview','modalEditar','modalExcluir'].forEach(fecharModal);
    });

    // ── MODAL PREVIEW / MODERAÇÃO ──────────────────────────────────
    function abrirModalPreview(titulo, resumo, conteudo, tipo, aprovacao, id) {
        document.getElementById('preview_titulo').textContent   = titulo;
        document.getElementById('preview_resumo').textContent   = resumo || '';
        document.getElementById('preview_conteudo').innerHTML   = conteudo || '<em style="color:var(--muted)">Sem conteúdo.</em>';

        // Badges dinâmicos
        const badgesEl = document.getElementById('preview_badges');
        const tipoLabels = { noticia:'Notícia', artigo:'Artigo', evento:'Evento', link:'Link externo' };
        const aprovLabels = { pendente:'Pendente', aprovada:'Aprovada', reprovada:'Reprovada' };
        const aprovClass  = { pendente:'badge-pending', aprovada:'badge-approved', reprovada:'badge-rejected' };
        badgesEl.innerHTML = `
            <span class="badge tipo-${tipo}">${tipoLabels[tipo] || tipo}</span>
            <span class="badge ${aprovClass[aprovacao]}">${aprovLabels[aprovacao] || aprovacao}</span>
        `;

        // Footer: mostra botões de moderação se pendente
        const footer = document.getElementById('preview_footer');
        footer.innerHTML = '<button type="button" class="btn-modal btn-cancel" onclick="fecharModal(\'modalPreview\')">Fechar</button>';

        if (aprovacao === 'pendente') {
            footer.innerHTML += `
                <form method="POST" action="/admin/noticia/${id}/rejeitar">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" class="btn-modal btn-danger"><i class="fa-solid fa-xmark"></i> Rejeitar</button>
                </form>
                <form method="POST" action="/admin/noticia/${id}/aprovar">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" class="btn-modal btn-save"><i class="fa-solid fa-check"></i> Aprovar</button>
                </form>
            `;
        }

        document.getElementById('modalPreview').classList.add('active');
    }

    // ── MODAL EDITAR ───────────────────────────────────────────────
    function abrirModalEditar(id, titulo, resumo, conteudo, tipo, link) {
        document.getElementById('edit_titulo').value   = titulo;
        document.getElementById('edit_resumo').value   = resumo;
        document.getElementById('edit_conteudo').value = conteudo;
        document.getElementById('edit_tipo').value     = tipo;
        document.getElementById('edit_link').value     = link;
        document.getElementById('formEditar').action   = '/admin/noticia/' + id + '/atualizar';
        document.getElementById('modalEditar').classList.add('active');
    }

    // ── MODAL EXCLUIR ──────────────────────────────────────────────
    function abrirModalExcluir(id, nome) {
        document.getElementById('excluir_nome').textContent = nome;
        document.getElementById('formExcluir').action       = '/admin/noticia/' + id + '/excluir';
        document.getElementById('modalExcluir').classList.add('active');
    }
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

    *, *::before, *::after { box-sizing: border-box; }

    :root {
        --primary: #0056b3; --primary-dark: #003d82;
        --success: #16a34a; --success-bg: #f0fdf4;
        --danger: #dc2626;  --danger-bg: #fef2f2;
        --warning: #d97706; --warning-bg: #fffbeb;
        --surface: #ffffff; --surface-2: #f8fafc;
        --border: #e2e8f0;  --text: #0f172a; --muted: #64748b;
        --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
        --shadow-hover: 0 4px 12px rgba(0,0,0,0.08), 0 12px 32px rgba(0,0,0,0.06);
    }

    .dashboard-wrap { font-family: 'DM Sans', sans-serif; width: 100%; padding: 20px 24px 60px; color: var(--text); overflow-x: hidden; }

    /* ── HEADER ── */
    .dash-header   { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; gap: 16px; flex-wrap: wrap; }
    .dash-title    { font-size: 22px; font-weight: 700; letter-spacing: -.5px; margin: 0; }
    .dash-sub      { font-size: 13px; color: var(--muted); display: block; margin-top: 2px; }
    .view-toggle   { display: flex; gap: 6px; align-items: center; }
    .toggle-btn    { width: 36px; height: 36px; border-radius: 9px; border: 1px solid var(--border); background: var(--surface); color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; transition: all .2s; }
    .toggle-btn.active { background: var(--primary); color: white; border-color: var(--primary); }

    /* ── FILTROS ── */
    .filtros-bar   { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; padding: 12px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); }
    .filtro-input  { padding: 7px 11px; border-radius: 8px; border: 1px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text); background: var(--surface-2); min-width: 180px; }
    .filtro-select { padding: 7px 11px; border-radius: 8px; border: 1px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text); background: var(--surface-2); cursor: pointer; }
    .filtro-btn    { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; background: var(--primary); color: white; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; border: none; cursor: pointer; }
    .filtro-limpar { font-size: 13px; color: var(--muted); text-decoration: none; font-weight: 500; }
    .filtro-limpar:hover { color: var(--text); }

    /* ── BADGES ── */
    .badge         { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
    .badge-approved{ background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0; }
    .badge-pending { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }
    .badge-rejected{ background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }
    .tipo-noticia  { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .tipo-artigo   { background: #fdf4ff; color: #9333ea; border: 1px solid #e9d5ff; }
    .tipo-evento   { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }
    .tipo-link     { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; }

    /* ── NOTÍCIA CARD VIEW ── */
    .noticia-card-view  { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow); margin-bottom: 12px; display: flex; gap: 0; overflow: hidden; transition: box-shadow .2s, transform .2s; }
    .noticia-card-view:hover { box-shadow: var(--shadow-hover); transform: translateY(-1px); }

    .noticia-thumb      { width: 120px; min-height: 100%; flex-shrink: 0; background-size: cover; background-position: center; }
    .noticia-thumb-empty{ background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--border); font-size: 28px; min-height: 120px; }

    .noticia-body       { flex: 1; min-width: 0; padding: 16px 18px; }
    .noticia-card-header{ display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 6px; flex-wrap: wrap; }
    .noticia-card-header h3 { font-size: 15px; font-weight: 700; }
    .noticia-badges     { display: flex; gap: 5px; flex-wrap: wrap; flex-shrink: 0; }
    .noticia-resumo     { font-size: 13px; color: var(--muted); line-height: 1.6; margin-bottom: 8px; }
    .noticia-meta-row   { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
    .meta-item          { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 4px; }

    .card-actions  { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn-action    { display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; border: none; transition: transform .15s, opacity .15s; }
    .btn-action:hover { transform: translateY(-1px); opacity: .88; }
    .btn-action.btn-preview { background: var(--surface-2); color: var(--text); border: 1px solid var(--border); }
    .btn-action.btn-approve { background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0; }
    .btn-action.btn-reject  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }
    .btn-action.btn-edit    { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .btn-action.btn-delete  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }

    /* ── LISTA VIEW ── */
    .lista-table    { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; box-shadow: var(--shadow); }
    .lista-header   { display: grid; grid-template-columns: 2.5fr 1fr 0.8fr 1fr 0.8fr 1.2fr; padding: 11px 18px; background: var(--surface-2); border-bottom: 1px solid var(--border); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); }
    .lista-row      { display: grid; grid-template-columns: 2.5fr 1fr 0.8fr 1fr 0.8fr 1.2fr; padding: 11px 18px; border-bottom: 1px solid var(--border); align-items: center; transition: background .15s; }
    .lista-row:last-child { border-bottom: none; }
    .lista-row:hover { background: var(--surface-2); }
    .lista-titulo   { display: flex; align-items: center; gap: 10px; }
    .lista-thumb    { width: 36px; height: 36px; border-radius: 8px; background-size: cover; background-position: center; flex-shrink: 0; }
    .lista-thumb-empty { background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--border); font-size: 14px; }
    .lista-titulo strong { font-size: 13px; font-weight: 600; }
    .lista-cell     { font-size: 13px; color: var(--muted); }
    .lista-acoes    { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }

    .btn-mini       { width: 30px; height: 30px; border-radius: 7px; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; border: none; transition: transform .15s, opacity .15s; }
    .btn-mini:hover { transform: translateY(-1px); opacity: .85; }
    .btn-mini.btn-preview { background: var(--surface-2); color: var(--text); border: 1px solid var(--border); }
    .btn-mini.btn-approve { background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0; }
    .btn-mini.btn-reject  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }
    .btn-mini.btn-edit    { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .btn-mini.btn-delete  { background: var(--danger-bg);  color: var(--danger);  border: 1px solid #fca5a5; }

    /* ── EMPTY ── */
    .empty-state    { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 44px; color: var(--muted); background: var(--surface); border: 1px dashed var(--border); border-radius: 12px; text-align: center; }
    .empty-state i  { font-size: 24px; color: var(--primary); }
    .empty-state p  { font-size: 14px; font-weight: 500; }

    /* ── MODAIS ── */
    .modal-overlay  { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 999; align-items: center; justify-content: center; padding: 16px; }
    .modal-overlay.active { display: flex; }
    .modal          { background: var(--surface); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.15); width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; }
    .modal-sm       { max-width: 400px; }
    .modal-lg       { max-width: 700px; }
    .modal-preview  { max-width: 680px; }

    .modal-header   { display: flex; justify-content: space-between; align-items: flex-start; padding: 18px 20px; border-bottom: 1px solid var(--border); gap: 12px; }
    .modal-header h3{ font-size: 16px; font-weight: 700; margin: 0; }
    .modal-close    { width: 30px; height: 30px; border-radius: 8px; border: none; background: var(--surface-2); color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; transition: background .2s; }
    .modal-close:hover { background: var(--border); }

    .modal-body     { padding: 20px; }
    .modal-body p   { font-size: 14px; line-height: 1.6; }
    .modal-footer   { display: flex; justify-content: flex-end; align-items: center; gap: 10px; padding: 14px 20px; border-top: 1px solid var(--border); background: var(--surface-2); border-radius: 0 0 16px 16px; flex-wrap: wrap; }

    /* Preview específico */
    .preview-body   { padding: 20px; }
    .preview-resumo { font-size: 14px; color: var(--muted); font-style: italic; line-height: 1.6; margin-bottom: 14px; }
    .preview-divider{ height: 1px; background: var(--border); margin-bottom: 14px; }
    .preview-conteudo { font-size: 14px; line-height: 1.8; color: var(--text); white-space: pre-wrap; max-height: 360px; overflow-y: auto; }

    /* Formulário */
    .form-row       { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .form-group     { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label { font-size: 12px; font-weight: 600; color: var(--muted); }
    .form-input     { padding: 9px 12px; border-radius: 9px; border: 1px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text); background: var(--surface-2); width: 100%; transition: border-color .2s; }
    .form-input:focus { outline: none; border-color: var(--primary); }
    .form-textarea  { min-height: 130px; resize: vertical; }
    .form-textarea-sm { min-height: 70px; }

    .btn-modal      { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; border-radius: 9px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: opacity .2s, transform .2s; }
    .btn-modal:hover{ transform: translateY(-1px); opacity: .88; }
    .btn-cancel     { background: var(--surface); color: var(--muted); border: 1px solid var(--border); }
    .btn-save       { background: var(--primary); color: white; }
    .btn-danger     { background: var(--danger); color: white; }

    @media (max-width: 640px) {
        .dashboard-wrap { padding: 16px 12px 40px; }
        .noticia-thumb  { width: 80px; }
        .lista-header   { display: none; }
        .lista-row      { grid-template-columns: 1fr; gap: 6px; }
        .form-row       { grid-template-columns: 1fr; }
    }
</style>
@endsection