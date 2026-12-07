<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada - Bella Vitta</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=4">
</head>
<body style="background-color: #fce1ab;">
<header>
    <img src="{{ asset('imagen/italicanva2.pnj.jfif') }}" alt="Banner do restaurante">
</header>
<main class="mensagem-conclusao">
    <div class="caixa-conclusao">
        <h1>Página não encontrada</h1>
        <p>O endereço que você tentou abrir não existe ou não pertence à sua conta.</p>
        <a href="{{ url('/') }}">Voltar ao início</a>
    </div>
</main>
</body>
</html>
