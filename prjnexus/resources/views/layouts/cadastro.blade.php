@extends('layouts.login')

@section('content')
<style>
    :root {
        --primary: #0056b3;
        --secondary: #ff6b35;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-section: #f8fafc;
        --border-color: #cbd5e1;
    }

    .cadastro-container {
        max-width: 600px;
        width: 100%;
        background: #ffffff;
        padding: 30px 40px;
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
        position: relative;
        animation: cardEntrance 0.6s ease-out;
    }

    @keyframes cardEntrance { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }

    .btn-voltar-topo {
        position: absolute; top: 20px; left: 20px; color: var(--text-muted);
        width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: var(--bg-section); text-decoration: none;
    }

    .header-cadastro { text-align: center; margin-bottom: 25px; }
    .header-cadastro h2 { color: var(--primary); font-size: 26px; font-weight: 800; }

    .form-section {
        background: var(--bg-section); padding: 20px; border-radius: 16px;
        margin-bottom: 20px; border: 1px solid var(--border-color);
    }

    .form-section h3 { font-size: 15px; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; color: var(--text-main); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .full-width { grid-column: span 2; }

    /* --- ALINHAMENTO DOS ÍCONES --- */
    .input-group { position: relative; width: 100%; }
    .input-group i {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: var(--text-muted); font-size: 14px; pointer-events: none;
    }

    input, select {
        width: 100%; padding: 12px 14px 12px 42px !important;
        border: 1.5px solid var(--border-color); border-radius: 10px;
        font-size: 14px; color: #000; font-weight: 600; background: #fff; transition: 0.3s;
    }

    input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1); }
    .error-msg { color: #ef4444; font-size: 11px; margin-top: 4px; display: block; font-weight: 600; }

    .btn-submit {
        width: 100%; background: var(--secondary); color: white; padding: 16px;
        border-radius: 12px; font-size: 16px; font-weight: 700; border: none; cursor: pointer;
        box-shadow: 0 8px 15px rgba(255, 107, 53, 0.2); transition: 0.3s;
    }
    .btn-submit:hover { transform: translateY(-2px); filter: brightness(1.1); }
</style>

<div class="cadastro-container">
    <a href="/acesso" class="btn-voltar-topo"><i class="fa-solid fa-chevron-left"></i></a>
    <div class="header-cadastro">
        <h2>Criar Conta</h2>
        <p style="font-size: 14px; color: var(--text-muted);">Junte-se a nós hoje mesmo.</p>
    </div>

    <form method="POST" action="/cadastro/usuario">
        @csrf
        <div class="form-section">
            <h3><i class="fa-solid fa-user"></i> Dados Pessoais</h3>
            <div class="form-grid">
                <div class="full-width">
                    <div class="input-group">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="nome_usuario" placeholder="Nome completo" value="{{ old('nome_usuario') }}" required>
                    </div>
                    @error('nome_usuario') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-id-card"></i>
                    <input type="text" name="cpf" placeholder="CPF" maxlength="11" value="{{ old('cpf') }}" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="telefone" placeholder="Telefone" value="{{ old('telefone') }}" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Senha" required>
                </div>
                <div class="input-group full-width">
                    <i class="fa-solid fa-shield-halved"></i>
                    <input type="password" name="password_confirmation" placeholder="Confirmar Senha" required>
                </div>
            </div>
        </div>
        <button type="submit" class="btn-submit">Finalizar Cadastro</button>
    </form>
</div>
@endsection