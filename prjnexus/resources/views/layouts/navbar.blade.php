<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELO - Portal de Notícias</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #0056b3;
            --primary-dark: #003d82;
            --secondary: #ff6b35;
            --secondary-hover: #e55a2b;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            /* Sombras avançadas */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            padding-top: 90px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* NAVBAR PREMIUM */
        .navbar {
            position: fixed;
            top: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1300px;
            height: 70px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 1000;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: var(--shadow-md);
        }

        .logo-img {
            height: 60px;
            width: auto;
            display: block;
            filter: drop-shadow(0 4px 6px rgba(0, 86, 179, 0.2));
        }

        .nav-group {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        /* Linha decorativa no hover */
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-login {
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-login:hover {
            opacity: 0.7;
        }

        .btn-signup {
            background: var(--primary);
            color: white !important;
            padding: 12px 24px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 8px 15px rgba(0, 86, 179, 0.2);
            border: 1px solid transparent;
        }

        .btn-signup:hover {
            background: var(--primary-dark);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 20px rgba(0, 86, 179, 0.3);
        }

        /* LOGOUT */
        .btn-logout {
            background: transparent;
            color: var(--text-muted);
            border: 1.5px solid #e2e8f0;
            padding: 10px 20px;
            border-radius: 14px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: #fff1f1;
            transform: translateY(-2px);
        }

        /* CONTEÚDO */
        .content {
            max-width: 1240px;
            margin: 0 auto;
            padding: 20px;
            min-height: calc(100vh - 120px);
            animation: fadeIn 0.6s ease-out;
        }

        .full-center {
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 0 !important;
        }

        /* ALERTAS ESTILIZADOS */
        .alert-success {
            background: #ffffff;
            color: #065f46;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 30px;
            border-left: 6px solid #10b981;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }

        .alert-success i {
            font-size: 22px;
            color: #10b981;
        }

        .alert-erro {
            background: #ffffff;
            color: #7f1d1d;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 30px;
            border-left: 6px solid #ef4444;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }

        .alert-erro i {
            font-size: 22px;
            color: #ef4444;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsividade */
        @media (max-width: 992px) {
            .nav-group {
                gap: 20px;
            }

            .nav-links {
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                width: 95%;
                padding: 0 15px;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>

<body>

    @php
        $isAuthPage = Request::is('cadastro/*') || Request::is('login/*') || Request::is('acesso');
    @endphp

    @if(!$isAuthPage)
        <nav class="navbar">
            <a href="/" class="logo">
                <img src="{{ asset('assets/EloIcon.png') }}" alt="ELO Logo" class="logo-img">
            </a>

            <div class="nav-group">
                <div class="nav-links">
                    <a href="/"><i class="fa-solid fa-house-chimney" style="font-size: 13px; margin-right: 5px;"></i>
                        Início</a>
                    <a href="/noticias">Notícias</a>

                    {{-- "Causas" só aparece para usuários do tipo responsavel_ong --}}
                    @auth
                        @if(Auth::user()->tipo_usuario === 'responsavel_ong')
                            <a href="/ongs">Causas</a>
                        @endif
                    @endauth
                </div>

                {{-- Botões de login/cadastro só aparecem para visitantes não autenticados --}}
                @guest
                    <div class="nav-auth">
                        <a href="/login/usuario" class="btn-login">Entrar</a>
                        <a href="/cadastro/usuario" class="btn-signup">Começar Agora</a>
                    </div>
                @else
                    {{-- Logout via POST com CSRF (obrigatório no Laravel) --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fa-solid fa-right-from-bracket"></i> Sair
                        </button>
                    </form>
                @endguest
            </div>
        </nav>
    @endif

    <div class="content {{ $isAuthPage ? 'full-center' : '' }}">
        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>
                    <strong style="display: block;">Sucesso!</strong>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(request('bloqueado'))
            <div class="alert-erro">
                <i class="fa-solid fa-lock"></i>
                <div>
                    <strong style="display: block;">Acesso restrito</strong>
                    Você precisa estar logado para acessar essa página.
                </div>
            </div>
        @endif

        @yield('content')
    </div>

</body>

</html>