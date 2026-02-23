<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>View Principal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        nav {
            background-color: #2c3e50;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        nav a:hover {
            color: #f1c40f;
        }

        .container {
            padding: 40px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Menu de Navegação -->
    <nav>
        <a href="{{ route('site.sobrenos') }}">Sobre Nós</a>
        <a href="{{ route('site.contato') }}">Contato</a>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="container">
        <h1>Bem-vindo à Página Principal</h1>
        <p>Utilize o menu acima para navegar entre as páginas.</p>
    </div>

</body>
</html>
