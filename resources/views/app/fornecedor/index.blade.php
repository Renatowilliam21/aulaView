
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Fornecedores</title>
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
            width: 70%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        li {
            margin: 5px 0;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <!-- Menu, se quiser reutilizar -->
    <nav>
        <a href="{{ route('site.sobrenos') }}">Sobre Nós</a>
        <a href="{{ route('site.contato') }}">Contato</a>
        <a href="{{ route('app.fornecedores') }}">Fornecedores</a>

    </nav>

    <div class="container">
        <h1>Lista de Fornecedores</h1>
        <hr>

        @if(!empty($fornecedores))
            <ul>
                @foreach($fornecedores as $nome)
                    <li>{{ $nome }}</li>
                @endforeach
            </ul>
        @else
            <p>Não há fornecedores cadastrados.</p>
        @endif
    </div>

</body>
</html>
