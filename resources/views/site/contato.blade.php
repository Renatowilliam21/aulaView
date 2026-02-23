<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contatos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .card {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .info {
            margin: 10px 0;
            font-size: 16px;
        }

        .label {
            font-weight: bold;
            color: #34495e;
        }
    </style>
</head>
<body>
 <!-- Menu de Navegação -->
    <nav>
        <a href="{{ route('site.sobrenos') }}">Sobre Nós</a>
        <a href="{{ route('site.contato') }}">Contato</a>
    </nav>
    
    <div class="card">
        <h2>📒 Agenda de Contato</h2>
        <hr>

        <div class="info">
            <span class="label">Nome:</span> {{ $nome }}
        </div>

        <div class="info">
            <span class="label">Profissão:</span> {{ $profissao }}
        </div>

        <div class="info">
            <span class="label">Telefone:</span> {{ $telefone }}
        </div>

        <div class="info">
            <span class="label">Email:</span> {{ $email }}
        </div>

    </div>

</body>
</html>
