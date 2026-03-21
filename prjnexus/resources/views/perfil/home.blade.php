<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Plataforma de Doações</title>
</head>
<body>

    <h1>Plataforma de Doações para ONGs</h1>

    <h2>Impacto da plataforma</h2>

    <p>ONGs cadastradas: {{ $totalOngs }}</p>
    <p>Usuários cadastrados: {{ $totalUsuarios }}</p>
    <p>Valor arrecadado: R$ {{ $totalDoacoesFinanceiras }}</p>
    <p>Itens doados: {{ $totalItensDoacoes }}</p>

</body>
</html>