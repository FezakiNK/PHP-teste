<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula de PHP</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-image: url("../img/fundoff.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        header {
            background-color: rgb(92, 19, 151);
            color: white;
            text-align: center;
            padding: 12px;
        }

        nav {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: clamp(15px, 3vw, 38px);
            padding: 10px;
            background-color: rgb(39, 23, 131);
            font-size: clamp(16px, 2vw, 20px);
        }

        nav a {
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.1s;
        }

        nav a:hover {
            color: rgb(151, 150, 150);
            transform: translateY(-4px);
            text-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
        }

        .nav1 {
            border-bottom: 2px solid white;
            border-radius: 0;
        }

        .nav1:hover {
            border-bottom: 2px solid rgb(151, 150, 150);
        }

        .caixa {
            width: 300px;
            margin: 40px auto;
            padding: 20px;
            background-color: rgb(8, 106, 163);
            border-radius: 10px;
            color: white;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            cursor: pointer;
        }
        p{
    color: white;
    font-size: 20px;
    text-shadow: 2px 3px 4px black;

}
    </style>
</head>

<body>

    <header>
        <h1>Aula de PHP</h1>
    </header>

    <nav>
        <a class="nav1" href="index.php">Início</a>
        <a href="pag2.php">Data</a>
        <a href="pag3.php">Variável</a>
    </nav>

    <div class="caixa">
        <form action="processamento.php" method="POST">

            <label for="nome">Nome:</label><br>
            <input type="text" id="nome" name="nome" required>

            <br><br>

            <label for="sobrenome">Sobrenome:</label><br>
            <input type="text" id="sobrenome" name="sobrenome" required>

            <br><br>

            <input type="submit" value="Enviar">

        </form>
    </div>

</body>
</html>