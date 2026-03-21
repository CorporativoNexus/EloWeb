@extends('layouts.login')

@section('content')

<style>
    :root {
        --primary: #0056b3;
        --secondary: #ff6b35;
        --secondary-hover: #e55a2b;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --white: #ffffff;
    }

    @keyframes cardEntrance {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-user-container {
        max-width: 450px;
        width: 100%;
        background: var(--white);
        padding: 40px; /* Reduzido de 50px para evitar cortes */
        border-radius: 28px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        position: relative;
        animation: cardEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(0, 0, 0, 0.02);
        margin: 0; /* Removido margin-top que empurrava para baixo */
    }

    .btn-voltar-topo {
        position: absolute;
        top: 20px;
        left: 20px;
        color: var(--text-muted);
        text-decoration: none;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f1f5f9;
        transition: 0.3s;
    }

    .btn-voltar-topo:hover {
        background: var(--primary);
        color: white;
        transform: translateX(-3px);
    }

    .login-user-container h2 {
        color: var(--text-main);
        font-size: 26px;
        text-align: center;
        margin-bottom: 8px;
        margin-top: 10px;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .subtitle {
        text-align: center;
        color: var(--text-muted);
        margin-bottom: 30px;
        font-size: 15px;
        line-height: 1.4;
    }

    .form-group {
        margin-bottom: 18px;
        position: relative;
    }

    .form-group i.input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
        pointer-events: none;
    }

    input {
        width: 100%;
        padding: 15px 15px 15px 50px;
        border: 2px solid #f1f5f9;
        border-radius: 14px;
        font-size: 15px;
        color: #000;
        background: #f8fafc;
        transition: 0.3s;
        font-weight: 600;
    }

    input::placeholder { color: #000000 !important; opacity: 0.6 !important; font-weight: 500; }

    input:focus {
        outline: none;
        border-color: var(--secondary);
        background: white;
        box-shadow: 0 8px 15px rgba(255, 107, 53, 0.05);
    }

    .btn-login {
        width: 100%;
        background: var(--secondary);
        color: white;
        padding: 16px;
        border: none;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 20px rgba(255, 107, 53, 0.2);
        margin-top: 10px;
    }

    .btn-login:hover {
        background: var(--secondary-hover);
        transform: translateY(-2px);
    }

    .register-link {
        margin-top: 25px;
        font-size: 14px;
        color: var(--text-muted);
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
        text-align: center;
    }

    .register-link a { color: var(--primary); text-decoration: none; font-weight: 700; }
</style>

<div class="login-user-container">
    <a href="/acesso" class="btn-voltar-topo" title="Voltar">
        <i class="fa-solid fa-chevron-left"></i>
    </a>

    <h2>Olá! Que bom ver você.</h2>
    <p class="subtitle">Entre na sua conta para continuar apoiando causas incríveis.</p>

    <form method="POST" action="/login/usuario">
        @csrf
        <div class="form-group">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email" placeholder="Seu e-mail de acesso" required>
        </div>

        <div class="form-group">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" name="password" placeholder="Sua senha secreta" required>
            <a href="#" style="display: block; text-align: right; font-size: 12px; margin-top: 6px; color: var(--text-muted); text-decoration: none;">Esqueceu sua senha?</a>
        </div>

        <button type="submit" class="btn-login">
            Entrar no ELO <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>

        <div class="register-link">
            Ainda não faz parte? <br>
            <a href="/cadastro/usuario">Crie sua conta agora</a>
        </div>
    </form>
</div>

@endsection