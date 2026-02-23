<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre Nós</title>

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

        p {
            line-height: 1.6;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <!-- Menu -->
    <nav>
        <a href="{{ route('site.index') }}">Home</a>
        <a href="{{ route('site.sobrenos') }}">Sobre Nós</a>
        <a href="{{ route('site.contato') }}">Contato</a>

    </nav>

    <!-- Conteúdo -->
    <div class="container">
        <h1>Sobre Nós</h1>
        <hr>

        <p>
            Somos do curso de <strong>Análise e Desenvolvimento de Sistemas</strong>
            do Instituto Federal de Educação, Ciência e Tecnologia do Ceará (IFCE),
            Campus Boa Viagem.
        </p>

        <p>
            Esta página foi desenvolvida na disciplina de <strong>Programação Web</strong>,
            onde estamos aprendendo sobre desenvolvimento de aplicações utilizando
            <strong>Laravel</strong> e <strong>PHP</strong>.
        </p>

        <p>
            Nosso objetivo é compreender a estrutura do padrão MVC, o funcionamento
            de rotas, controllers e views, além de aplicar boas práticas no
            desenvolvimento de sistemas web.
        </p>
    </div>

</body>
</html>
