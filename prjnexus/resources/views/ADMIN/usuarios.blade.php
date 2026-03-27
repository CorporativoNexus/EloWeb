@extends('layouts.navbar')

@section('content')
<div class="dashboard-wrap">

    <header class="dash-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>
            <h1 class="dash-title">Gerenciar Usuários</h1>
            <span class="dash-sub">{{ $usuarios->count() }} usuário{{ $usuarios->count() !== 1 ? 's' : '' }} encontrado{{ $usuarios->count() !== 1 ? 's' : '' }}</span>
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
    <form method="GET" action="{{ route('admin.usuarios') }}" class="filtros-bar">
        <input type="text" name="busca" value="{{ request('busca') }}" placeholder="Buscar por nome ou e-mail..." class="filtro-input">

        <select name="tipo" class="filtro-select">
            <option value="">Todos os tipos</option>
            <option value="usuario"         {{ request('tipo') === 'usuario'         ? 'selected' : '' }}>Doadores</option>
            <option value="responsavel_ong" {{ request('tipo') === 'responsavel_ong' ? 'selected' : '' }}>Responsáveis ONG</option>
            <option value="admin"           {{ request('tipo') === 'admin'           ? 'selected' : '' }}>Admins</option>
        </select>

        <select name="ordem" class="filtro-select">
            <option value="recentes" {{ $ordem === 'recentes' ? 'selected' : '' }}>Mais recentes</option>
            <option value="antigas"  {{ $ordem === 'antigas'  ? 'selected' : '' }}>Mais antigos</option>
        </select>

        <button type="submit" class="filtro-btn"><i class="fa-solid fa-filter"></i> Filtrar</button>

        @if(request()->hasAny(['busca', 'tipo', 'ordem']))
            <a href="{{ route('admin.usuarios') }}" class="filtro-limpar">Limpar</a>
        @endif
    </form>

    {{-- VIEW: CARDS --}}
    <div id="viewCards">
        @forelse($usuarios as $usuario)
            <div class="usuario-card">
                <div class="usuario-avatar">{{ mb_substr($usuario->nome_usuario, 0, 2) }}</div>
                <div class="usuario-body">
                    <div class="usuario-header">
                        <h3>{{ $usuario->nome_usuario }}</h3>
                        <span class="badge tipo-{{ $usuario->tipo_usuario }}">
                            @if($usuario->tipo_usuario === 'admin') Admin
                            @elseif($usuario->tipo_usuario === 'responsavel_ong') Resp. ONG
                            @else Doador
                            @endif
                        </span>
                    </div>
                    <div class="usuario-meta">
                        <span class="meta-item"><i class="fa-solid fa-envelope"></i> {{ $usuario->email }}</span>
                        <span class="meta-item"><i class="fa-solid fa-phone"></i> {{ $usuario->telefone }}</span>
                        @if($usuario->cidade)
                            <span class="meta-item"><i class="fa-solid fa-location-dot"></i> {{ $usuario->cidade }}, {{ $usuario->estado }}</span>
                        @endif
                        <span class="meta-item"><i class="fa-regular fa-calendar"></i> {{ $usuario->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn-action btn-edit" onclick="abrirModalEditar({{ $usuario->id }}, '{{ addslashes($usuario->nome_usuario) }}', '{{ addslashes($usuario->email) }}', '{{ $usuario->telefone }}', '{{ $usuario->tipo_usuario }}')">
                            <i class="fa-solid fa-pen"></i> Editar
                        </button>
                        <button class="btn-action btn-delete" onclick="abrirModalExcluir({{ $usuario->id }}, '{{ addslashes($usuario->nome_usuario) }}')">
                            <i class="fa-solid fa-trash"></i> Excluir
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fa-solid fa-users"></i>
                <p>Nenhum usuário encontrado.</p>
            </div>
        @endforelse
    </div>

    {{-- VIEW: LISTA --}}
    <div id="viewLista" style="display:none;">
        <div class="lista-table">
            <div class="lista-header">
                <span>Usuário</span>
                <span>E-mail</span>
                <span>Telefone</span>
                <span>Tipo</span>
                <span>Cadastro</span>
                <span>Ações</span>
            </div>
            @forelse($usuarios as $usuario)
                <div class="lista-row">
                    <span class="lista-nome">
                        <div class="lista-avatar">{{ mb_substr($usuario->nome_usuario, 0, 2) }}</div>
                        <strong>{{ $usuario->nome_usuario }}</strong>
                    </span>
                    <span class="lista-cell">{{ $usuario->email }}</span>
                    <span class="lista-cell">{{ $usuario->telefone }}</span>
                    <span class="lista-cell">
                        <span class="badge tipo-{{ $usuario->tipo_usuario }}" style="font-size:10px;">
                            @if($usuario->tipo_usuario === 'admin') Admin
                            @elseif($usuario->tipo_usuario === 'responsavel_ong') Resp. ONG
                            @else Doador
                            @endif
                        </span>
                    </span>
                    <span class="lista-cell">{{ $usuario->created_at->format('d/m/Y') }}</span>
                    <span class="lista-cell lista-acoes">
                        <button class="btn-mini btn-edit" onclick="abrirModalEditar({{ $usuario->id }}, '{{ addslashes($usuario->nome_usuario) }}', '{{ addslashes($usuario->email) }}', '{{ $usuario->telefone }}', '{{ $usuario->tipo_usuario }}')">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="btn-mini btn-delete" onclick="abrirModalExcluir({{ $usuario->id }}, '{{ addslashes($usuario->nome_usuario) }}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </span>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fa-solid fa-users"></i>
                    <p>Nenhum usuário encontrado.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- MODAL: EDITAR USUÁRIO --}}
<div class="modal-overlay" id="modalEditar" onclick="fecharModal('modalEditar')">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Editar Usuário</h3>
            <button class="modal-close" onclick="fecharModal('modalEditar')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" id="formEditar">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nome</label>
                        <input type="text" name="nome_usuario" id="edit_nome" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="text" name="telefone" id="edit_telefone" class="form-input">
                    </div>
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" id="edit_email" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Tipo de usuário</label>
                    <select name="tipo_usuario" id="edit_tipo" class="form-input">
                        <option value="usuario">Doador</option>
                        <option value="responsavel_ong">Responsável ONG</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="fecharModal('modalEditar')">Cancelar</button>
                <button type="submit" class="btn-modal btn-save"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: EXCLUIR USUÁRIO --}}
<div class="modal-overlay" id="modalExcluir" onclick="fecharModal('modalExcluir')">
    <div class="modal modal-sm" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Excluir Usuário</h3>
            <button class="modal-close" onclick="fecharModal('modalExcluir')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p>Tem certeza que deseja excluir o usuário <strong id="excluir_nome"></strong>? Esta ação não pode ser desfeita.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal btn-cancel" onclick="fecharModal('modalExcluir')">Cancelar</button>
            <form method="POST" id="formExcluir">
                @csrf
                <button type="submit" class="btn-modal btn-danger"><i class="fa-solid fa-trash"></i> Excluir</button>
            </form>
        </div>
    </div>
</div>

<script>
    function setView(tipo) {
        document.getElementById('viewCards').style.display = tipo === 'cards' ? 'block' : 'none';
        document.getElementById('viewLista').style.display = tipo === 'lista' ? 'block' : 'none';
        document.getElementById('btnCards').classList.toggle('active', tipo === 'cards');
        document.getElementById('btnLista').classList.toggle('active', tipo === 'lista');
        localStorage.setItem('adminUsuariosView', tipo);
    }

    const savedView = localStorage.getItem('adminUsuariosView') || 'cards';
    setView(savedView);

    function abrirModalEditar(id, nome, email, telefone, tipo) {
        document.getElementById('edit_nome').value     = nome;
        document.getElementById('edit_email').value    = email;
        document.getElementById('edit_telefone').value = telefone;
        document.getElementById('edit_tipo').value     = tipo;
        document.getElementById('formEditar').action   = '/admin/usuario/' + id + '/atualizar';
        document.getElementById('modalEditar').classList.add('active');
    }

    function abrirModalExcluir(id, nome) {
        document.getElementById('excluir_nome').textContent = nome;
        document.getElementById('formExcluir').action       = '/admin/usuario/' + id + '/excluir';
        document.getElementById('modalExcluir').classList.add('active');
    }

    function fecharModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            fecharModal('modalEditar');
            fecharModal('modalExcluir');
        }
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

    *, *::before, *::after { box-sizing: border-box; }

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
        width: 100%; padding: 20px 24px 60px;
        color: var(--text); overflow-x: hidden;
    }

    .back-link {
        font-size: 13px; font-weight: 600; color: var(--primary);
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px;
    }

    .dash-title { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; margin: 0; }
    .dash-sub { font-size: 13px; color: var(--muted); display: block; margin-top: 2px; }

    .dash-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        margin-bottom: 20px; gap: 16px; flex-wrap: wrap;
    }

    .view-toggle { display: flex; gap: 6px; align-items: center; }

    .toggle-btn {
        width: 36px; height: 36px; border-radius: 9px;
        border: 1px solid var(--border); background: var(--surface);
        color: var(--muted); cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; transition: all 0.2s;
    }

    .toggle-btn.active { background: var(--primary); color: white; border-color: var(--primary); }

    .filtros-bar {
        display: flex; gap: 10px; align-items: center; flex-wrap: wrap;
        margin-bottom: 20px; padding: 12px 16px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 12px; box-shadow: var(--shadow);
    }

    .filtro-input {
        padding: 7px 11px; border-radius: 8px; border: 1px solid var(--border);
        font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text);
        background: var(--surface-2); min-width: 200px;
    }

    .filtro-select {
        padding: 7px 11px; border-radius: 8px; border: 1px solid var(--border);
        font-family: 'DM Sans', sans-serif; font-size: 13px;
        color: var(--text); background: var(--surface-2); cursor: pointer;
    }

    .filtro-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px; border-radius: 8px; background: var(--primary);
        color: white; font-family: 'DM Sans', sans-serif;
        font-size: 13px; font-weight: 600; border: none; cursor: pointer;
    }

    .filtro-limpar { font-size: 13px; color: var(--muted); text-decoration: none; font-weight: 500; }
    .filtro-limpar:hover { color: var(--text); }

    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600;
    }

    .tipo-usuario         { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .tipo-responsavel_ong { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }
    .tipo-admin           { background: #fdf4ff; color: #9333ea; border: 1px solid #e9d5ff; }

    /* CARD */
    .usuario-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 14px; box-shadow: var(--shadow); margin-bottom: 12px;
        display: flex; gap: 16px; padding: 16px 18px;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .usuario-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-1px); }

    .usuario-avatar {
        width: 46px; height: 46px; border-radius: 12px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white; font-weight: 700; font-size: 16px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; text-transform: uppercase;
    }

    .usuario-body { flex: 1; min-width: 0; }
    .usuario-header { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; flex-wrap: wrap; }
    .usuario-header h3 { font-size: 15px; font-weight: 700; }
    .usuario-meta { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
    .meta-item { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 4px; }

    .card-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .btn-action {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 13px; border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 600;
        cursor: pointer; border: none; transition: transform 0.15s, opacity 0.15s;
    }

    .btn-action:hover { transform: translateY(-1px); opacity: 0.88; }
    .btn-action.btn-edit   { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .btn-action.btn-delete { background: var(--danger-bg); color: var(--danger); border: 1px solid #fca5a5; }

    /* LISTA */
    .lista-table {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 14px; overflow: hidden; box-shadow: var(--shadow);
    }

    .lista-header {
        display: grid; grid-template-columns: 1.5fr 2fr 1.2fr 1fr 1fr 0.8fr;
        padding: 11px 18px; background: var(--surface-2);
        border-bottom: 1px solid var(--border);
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.07em; color: var(--muted);
    }

    .lista-row {
        display: grid; grid-template-columns: 1.5fr 2fr 1.2fr 1fr 1fr 0.8fr;
        padding: 12px 18px; border-bottom: 1px solid var(--border);
        align-items: center; transition: background 0.15s;
    }

    .lista-row:last-child { border-bottom: none; }
    .lista-row:hover { background: var(--surface-2); }

    .lista-nome { display: flex; align-items: center; gap: 10px; }

    .lista-avatar {
        width: 32px; height: 32px; border-radius: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white; font-weight: 700; font-size: 11px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; text-transform: uppercase;
    }

    .lista-nome strong { font-size: 13px; font-weight: 600; }
    .lista-cell { font-size: 13px; color: var(--muted); }
    .lista-acoes { display: flex; align-items: center; gap: 6px; }

    .btn-mini {
        width: 30px; height: 30px; border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; cursor: pointer; border: none;
        transition: transform 0.15s, opacity 0.15s;
    }

    .btn-mini:hover { transform: translateY(-1px); opacity: 0.85; }
    .btn-mini.btn-edit   { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
    .btn-mini.btn-delete { background: var(--danger-bg); color: var(--danger); border: 1px solid #fca5a5; }

    /* EMPTY */
    .empty-state {
        display: flex; flex-direction: column; align-items: center; gap: 10px;
        padding: 44px; color: var(--muted); background: var(--surface);
        border: 1px dashed var(--border); border-radius: 12px; text-align: center;
    }

    .empty-state i { font-size: 24px; color: var(--primary); }
    .empty-state p { font-size: 14px; font-weight: 500; }

    /* MODAL */
    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.4); z-index: 999;
        align-items: center; justify-content: center; padding: 16px;
    }

    .modal-overlay.active { display: flex; }

    .modal {
        background: var(--surface); border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        width: 100%; max-width: 520px;
        max-height: 90vh; overflow-y: auto;
    }

    .modal-sm { max-width: 400px; }

    .modal-header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 18px 20px; border-bottom: 1px solid var(--border);
    }

    .modal-header h3 { font-size: 16px; font-weight: 700; margin: 0; }

    .modal-close {
        width: 30px; height: 30px; border-radius: 8px; border: none;
        background: var(--surface-2); color: var(--muted);
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        font-size: 14px; transition: background 0.2s;
    }

    .modal-close:hover { background: var(--border); }

    .modal-body { padding: 20px; }
    .modal-body p { font-size: 14px; line-height: 1.6; }

    .modal-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding: 14px 20px; border-top: 1px solid var(--border);
        background: var(--surface-2); border-radius: 0 0 16px 16px;
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label { font-size: 12px; font-weight: 600; color: var(--muted); }

    .form-input {
        padding: 9px 12px; border-radius: 9px; border: 1px solid var(--border);
        font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--text);
        background: var(--surface-2); width: 100%;
    }

    .form-input:focus { outline: none; border-color: var(--primary); }

    .btn-modal {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 9px;
        font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600;
        cursor: pointer; border: none; transition: opacity 0.2s, transform 0.2s;
    }

    .btn-modal:hover { transform: translateY(-1px); opacity: 0.88; }
    .btn-cancel { background: var(--surface); color: var(--muted); border: 1px solid var(--border); }
    .btn-save   { background: var(--primary); color: white; }
    .btn-danger { background: var(--danger); color: white; }

    @media (max-width: 640px) {
        .dashboard-wrap { padding: 16px 12px 40px; }
        .lista-header { display: none; }
        .lista-row { grid-template-columns: 1fr; gap: 6px; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>
@endsection