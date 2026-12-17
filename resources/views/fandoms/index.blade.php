<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fandoms | LUMI</title>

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
            border-bottom: 1px solid #eee;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            color: #E78EAA;
        }

        header a {
            text-decoration: none;
            color: #353535;
            margin-left: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .titulo {
            text-align: center;
            margin-bottom: 35px;
        }

        .titulo h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .titulo p {
            color: #777;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #f1dce3;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px #00000010;
        }

        .card h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .card p {
            color: #888;
            margin-bottom: 18px;
        }

        .botao {
            display: inline-block;
            background: #F2A7BB;
            color: #353535;
            padding: 10px 22px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .botao:hover {
            background: #E78EAA;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            header a {
                margin: 0 8px;
            }

            .titulo h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">LUMI</div>

        <nav>
            <a href="/">Início</a>
            <a href="/fandoms">Fandoms</a>
        </nav>
    </header>

    <main class="container">

        <div class="titulo">
            <h1>Explore os Fandoms 💗</h1>
            <p>Encontre seu grupo favorito e conecte-se com fãs do mundo inteiro.</p>
        </div>

        <div class="grid">

            @forelse ($fandoms as $fandom)

                <div class="card">
                    <h2>{{ $fandom->name }}</h2>

                    <p>{{ $fandom->fandom_name }}</p>
            <a href="{{ route('fandoms.show', $fandom->slug) }}" class="botao">
            Conhecer fandom
            </a>
                </div>

            @empty

                <p>Nenhum fandom encontrado.</p>

            @endforelse

        </div>

    </main>

</body>
</html>