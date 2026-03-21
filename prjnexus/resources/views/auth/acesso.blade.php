<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Acesso ao Sistema - ELO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Variáveis de Cores (Importadas do primeiro código) */
        :root {
            --azul: #2563eb;
            --azul-dark: #1e40af;
            --laranja: #f97316;
            --texto: #1f2937;
            --texto-suave: #64748b;
            --bg-body: #f5f7fb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            background: var(--bg-body);
            color: var(--texto);
        }

        /* COLUNA ESQUERDA (IMPACTO) */
        .left {
            flex: 1;
            background: linear-gradient(135deg, var(--azul) 0%, var(--azul-dark) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
            position: relative;
            overflow: hidden;
        }

        .left::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .left h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .left p {
            font-size: 18px;
            line-height: 1.6;
            max-width: 480px;
            opacity: 0.9;
        }

        /* COLUNA DIREITA (SELEÇÃO) */
        .right {
            flex: 1.2;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .selection-container {
            width: 100%;
            max-width: 600px;
        }

        .selection-container h2 {
            color: var(--azul);
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 800;
            text-align: center;
        }

        .selection-subtitle {
            color: var(--texto-suave);
            margin-bottom: 35px;
            text-align: center;
        }

        /* GRID DE CARDS */
        .grid-acesso {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card-acesso {
            background: white;
            padding: 30px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .card-acesso:hover {
            transform: translateY(-8px);
            border-color: var(--azul);
            box-shadow: 0 15px 35px rgba(0, 86, 179, 0.1);
        }

        .card-acesso i {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .icon-user { color: var(--laranja); }
        .icon-ong { color: var(--azul); }

        .card-acesso h3 {
            margin: 5px 0;
            color: var(--texto);
            font-size: 18px;
            font-weight: 700;
        }

        .card-acesso p {
            color: var(--texto-suave);
            font-size: 13px;
            line-height: 1.4;
            margin-bottom: 0;
        }

        .btn-escolha {
            margin-top: 15px;
            padding: 8px 20px;
            border-radius: 30px;
            background: #f1f5f9;
            color: var(--texto);
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .card-acesso:hover .btn-escolha {
            background: var(--azul);
            color: white;
        }

        /* LINKS INFERIORES */
        .footer-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 0 10px;
        }

        .link-visitante {
            color: var(--texto-suave);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .link-visitante:hover {
            color: var(--azul);
        }

        .admin-access a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .admin-access a:hover {
            color: var(--texto-suave);
        }

        /* RESPONSIVIDADE */
        @media (max-width: 900px) {
            body { flex-direction: column; height: auto; }
            .left { padding: 40px 20px; text-align: center; align-items: center; }
            .grid-acesso { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="left">
        <h1>ELO</h1>
        <p>
            Conectando corações solidários a causas que transformam vidas. 
            Nossa plataforma facilita a gestão de doações e a transparência para ONGs em todo o Brasil.
        </p>
    </div>

    <div class="right">
        <div class="selection-container">
            <h2>Bem-vindo de volta!</h2>
            <p class="selection-subtitle">Escolha como você deseja acessar sua conta.</p>

            <div class="grid-acesso">
                <a href="/login/usuario" class="card-acesso">
                    <i class="fa-solid fa-circle-user icon-user"></i>
                    <h3>Sou Doador</h3>
                    <p>Quero apoiar causas e acompanhar o impacto.</p>
                    <div class="btn-escolha">Entrar</div>
                </a>

                <a href="/login/ong" class="card-acesso">
                    <i class="fa-solid fa-house-chimney-medical icon-ong"></i>
                    <h3>Sou uma ONG</h3>
                    <p>Quero gerenciar campanhas e postar notícias.</p>
                    <div class="btn-escolha">Entrar</div>
                </a>
            </div>

            <div class="footer-links">
                <a href="/" class="link-visitante">
                    <i class="fa-solid fa-arrow-left"></i> Voltar ao site
                </a>

                <div class="admin-access">
                    <a href="/login/admin">
                        <i class="fa-solid fa-lock"></i> Área do Admin
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>