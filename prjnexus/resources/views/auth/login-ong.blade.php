@extends('layouts.login')

@section('content')

<style>
    :root {
        --primary-ong: #0056b3;
        --primary-hover: #004494;
        --secondary: #ff6b35;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --danger: #ef4444;
        --warning: #f59e0b;
    }

    @keyframes cardEntrance {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-ong-container {
        max-width: 450px;
        width: 100%;
        background: #ffffff;
        padding: 40px;
        border-radius: 28px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        position: relative;
        animation: cardEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(0,0,0,0.02);
        margin: 0;
    }

    /* Estilo para os Alertas de Status (Aprovação/Reprovação) */
    .alert-custom {
        padding: 14px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.4;
    }

    .alert-danger {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .alert-warning {
        background-color: #fffbeb;
        color: #92400e;
        border: 1px solid #fef3c7;
    }

    .alert-success {
        background-color: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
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
        z-index: 10;
    }

    .login-ong-container h2 {
        color: var(--primary-ong);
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
        color: #cbd5e1;
        transition: 0.3s;
        pointer-events: none;
    }

    input {
        width: 100%;
        padding: 15px 15px 15px 50px;
        border: 2px solid var(--border-color);
        border-radius: 14px;
        font-size: 15px;
        color: #000000;
        background: #fcfcfc;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    input:focus {
        outline: none;
        border-color: var(--primary-ong);
        background: white;
    }

    .btn-ong {
        width: 100%;
        background: linear-gradient(135deg, var(--primary-ong), #004494);
        color: white;
        padding: 16px;
        border: none;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.4s;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 20px rgba(0, 86, 179, 0.2);
    }

    .footer-links {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
        color: var(--text-muted);
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .footer-links a {
        color: var(--secondary);
        text-decoration: none;
        font-weight: 700;
    }
</style>

<div class="login-ong-container">
    <a href="/acesso" class="btn-voltar-topo" title="Voltar">
        <i class="fa-solid fa-chevron-left"></i>
    </a>

    <h2>Painel da ONG</h2>
    <p class="subtitle">Acesse sua conta para gerenciar campanhas e visualizar doações.</p>

    {{-- BLOCO DE MENSAGENS DE STATUS --}}
    @if($errors->any())
        @php
            $errorMessage = $errors->first();
            // Lógica para definir a cor do alerta baseada no texto da mensagem enviada pelo Controller
            $isWaiting = str_contains($errorMessage, 'análise') || str_contains($errorMessage, 'aguarde');
        @endphp
        
        <div class="alert-custom {{ $isWaiting ? 'alert-warning' : 'alert-danger' }}">
            <i class="fa-solid {{ $isWaiting ? 'fa-clock' : 'fa-circle-xmark' }}"></i>
            {{ $errorMessage }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert-custom alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/login/ong">
        @csrf

        <div class="form-group">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input 
                type="email" 
                name="email" 
                placeholder="E-mail da instituição" 
                value="{{ old('email') }}" 
                required
            >
        </div>

        <div class="form-group">
            <i class="fa-solid fa-lock input-icon"></i>
            <input 
                type="password" 
                name="password" 
                placeholder="Senha de acesso" 
                required
            >
        </div>

        <button type="submit" class="btn-ong">
            Acessar Painel <i class="fa-solid fa-right-to-bracket"></i>
        </button>

        <div class="footer-links">
            Sua instituição ainda não é parceira? <br>
            <a href="/cadastro/ong">Cadastre sua ONG no ELO</a>
        </div>
    </form>
</div>

@endsection