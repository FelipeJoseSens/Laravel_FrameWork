<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        .container {
            padding: 20px;
            text-align: center;
        }
        .btn-contato {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Olá, Mundo!</h1>
        <p>Bem-vindo à página inicial. Esta é uma página de apresentação.</p>
        <a href="{{ route('contato') }}" class="btn-contato">Contato</a>
    </div>
</body>
</html>