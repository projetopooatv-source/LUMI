<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fandom->name }} | LUMI</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #FFF9EF;
            color: #353535;
        }

        header {
            background: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            color: #E78EAA;
        }

        header a {
            color: #353535;
            text-decoration: none;
        }

        main {
            max-width: 850px;
            margin: 55px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 45px 25px;
            border-radius: 22px;
            text-align: center;
            border: 1px solid #f1dce3;
        }

        h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .nome {
            color: #D982A0;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .descricao {
            color: #777;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .membros {
            margin-bottom: 25px;
        }

        .botao {
            display: inline-block;
            background: #F2A7BB;
            color: #353535;
            padding: 13px 28px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }

        .voltar {
            display: block;
            margin-top: 25px;
            color: #D982A0;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">LUMI</div>
    <a href="{{ route('fandoms.index') }}">← Todos os fandoms</a>
</header>

<main>
    <section class="card">

        <h1>{{ $fandom->name }}</h1>

        <div class="nome">
            Fandom: {{ $fandom->fandom_name }}
        </div>

        <p class="descricao">
            {{ $fandom->description ?? 'Bem-vindo à comunidade de fãs de ' . $fandom->name . '! Conheça outros fãs e compartilhe sua paixão pela música.' }}
        </p>

        <div class="membros">
            👥 {{ $fandom->users_count }} membros
        </div>

        <a href="#" class="botao">Participar do fandom</a>

        <a href="{{ route('fandoms.index') }}" class="voltar">
            Voltar para os fandoms
        </a>

    </section>
</main>

</body>
</html>