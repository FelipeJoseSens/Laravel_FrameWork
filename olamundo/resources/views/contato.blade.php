<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato</title>
    <style>
        .container {
            padding: 20px;
            text-align: center;
        }
        .btn-home {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contato</h1>
        <p>Entre em contato conosco através dos seguintes meios:</p>
        <ul>
            <li>Email: felipe.pwII@live.com</li>
            <li>Celular: (47) 98856-7985</li>
            <li>Nome: Felipe da TI</li>
        </ul>
        <a href="{{ route('home') }}" class="btn-home">Voltar para Home</a>
    </div>
</body>
</html>