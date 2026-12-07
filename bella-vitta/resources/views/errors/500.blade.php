<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro no servidor - Bella Vitta</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=4">
</head>
<body style="background-color: #fce1ab;">
<header>
    <img src="{{ asset('imagen/italicanva2.pnj.jfif') }}" alt="Banner do restaurante">
</header>
<main class="mensagem-conclusao">
    <div class="caixa-conclusao">
        <h1>Erro no servidor</h1>
        <p>Ocorreu um erro inesperado. Tente novamente em instantes.</p>
        <a href="{{ url('/') }}">Voltar ao início</a>
    </div>
</main>
</body>
</html>
