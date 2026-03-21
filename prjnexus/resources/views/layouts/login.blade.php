<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELO - Acesso ao Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --primary: #0056b3;
            --text-main: #1e293b;
        }

        * { box-sizing: border-box; -webkit-font-smoothing: antialiased; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-gradient);
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Alinha ao topo */
            align-items: center;
            min-height: 100vh;
            padding: 10px 20px; /* Reduzido para o card subir */
            color: var(--text-main);
        }

        .brand-logo {
            margin-top: 5px;
            margin-bottom: 10px; /* Espaço mínimo entre logo e card */
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeInDown 0.8s ease-out;
        }

        .brand-logo i { font-size: 32px; color: var(--primary); }

        .main-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        footer {
            margin-top: auto; 
            padding: 15px 0;
            font-size: 13px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <a href="/" class="brand-logo">
        <i class="fa-solid fa-hands-holding-circle"></i>
    </a>

    <div class="main-wrapper">
        @yield('content')
    </div>

    <footer>
        &copy; {{ date('Y') }} ELO - Conectando causas e pessoas.
    </footer>

</body>
</html>