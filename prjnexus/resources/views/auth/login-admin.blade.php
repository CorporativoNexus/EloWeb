@extends('layouts.navbar')

@section('content')
<style>
    /* Background animado sutil para área restrita */
    body {
        background-color: #f1f5f9;
        background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px);
        background-size: 24px 24px;
    }

    .admin-entrance-container {
        width: 100%;
        max-width: 420px;
        animation: fadeInScale 0.5s ease-out;
    }

    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .login-adm-container {
        background: #ffffff;
        padding: 50px 40px;
        border-radius: 24px;
        box-shadow: 
            0 10px 15px -3px rgba(0, 0, 0, 0.1),
            0 25px 50px -12px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 1);
        position: relative;
        overflow: hidden;
    }

    /* Detalhe de segurança no topo */
    .security-badge {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #0f172a, #334155, #0f172a);
        background-size: 200% 100%;
        animation: gradientMove 3s linear infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 100% 0%; }
        100% { background-position: -100% 0%; }
    }

    .form-group {
        margin-bottom: 18px;
        position: relative;
    }

    .form-group i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 18px;
        transition: 0.3s;
        z-index: 10;
    }

    input {
        width: 100%;
        padding: 16px 20px 16px 52px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 500;
        color: #0f172a;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    input:focus {
        outline: none;
        background: #fff;
        border-color: #0f172a;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05);
    }

    /* Highlight do ícone no focus */
    input:focus + i {
        color: #0f172a;
    }

    input::placeholder { 
        color: #000 !important; 
        opacity: 0.5; 
        font-weight: 500;
    }

    .btn-adm {
        width: 100%;
        background: #0f172a;
        color: #fff;
        padding: 16px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .btn-adm:hover {
        background: #000;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-adm:active {
        transform: translateY(0);
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .back-link:hover {
        color: #475569;
    }

    /* Estilo para erros de validação (Laravel) */
    .error-msg {
        color: #ef4444;
        font-size: 12px;
        margin-top: 5px;
        font-weight: 600;
    }
</style>

<div class="admin-entrance-container">
    <div class="login-adm-container">
        <div class="security-badge"></div>
        
        <div style="text-align: center; margin-bottom: 35px;">
            <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fa-solid fa-shield-check" style="font-size: 32px; color: #0f172a;"></i>
            </div>
            <h2 style="margin: 0; font-weight: 800; color: #0f172a; letter-spacing: -0.5px;">Acesso Restrito</h2>
            <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Identifique-se para gerenciar o ELO</p>
        </div>

        {{-- Importante: A rota /login/admin deve processar a lógica e redirecionar para a Dashboard --}}
        <form method="POST" action="/login/admin">
            @csrf
            
            <div class="form-group">
                <input type="email" name="email" id="email" placeholder="E-mail Administrativo" required autofocus>
                <i class="fa-solid fa-envelope-lock"></i>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <input type="password" name="password" id="password" placeholder="Chave de Acesso" required>
                <i class="fa-solid fa-key-skeleton"></i>
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn-adm">
                Autenticar e Entrar
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
            
            <div style="text-align: center; margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                <a href="/acesso" class="back-link">
                    <i class="fa-solid fa-chevron-left"></i> Voltar ao Portal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection