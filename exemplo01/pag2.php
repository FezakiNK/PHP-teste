<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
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

        .nav2 {
            border-bottom: 2px solid white;
            border-radius: 0;
        }

        .nav2:hover {
            border-bottom: 2px solid rgb(151, 150, 150);
        }
    </style>

    <body>
        <header>
        <h1>Meu Site</h1>
    </header>

    <nav>
        <a href="index.php">Início</a>
        <a class="nav2" href="pag2.php">Data</a>
        <a href="pag3.php">Variavel</a>
    </nav>

        <?php
        echo "<p>A data atual é: " . date("d/m/Y") . "</p>";
        ?>
        <br>

        <h1>Calculos matematicos</h1>

        <br>

        <?php

            $n1 = 10;
            $n2 = 10;
            $soma = $n1 + $n2;
            echo "<p>A soma de $n1 + $n2 = $soma</p>";

            $n1 = 10;
            $n2 = 5;
            $subtração = $n1 - $n2;
            echo "<p>A subtração de $n1 - $n2 = $subtração</p>";

            $n1 = 10;
            $n2 = 10;
            $mul = $n1 * $n2;
            echo "<p>A multiplicação de $n1 x $n2 = $mul</p>";

            $n1 = 10;
            $n2 = 2;
            $divi = $n1 / $n2;
            echo "<p>A divisão de $n1 / $n2 = $divi</p>";

            $n1 = 6;
            $n2 = 7;
            $media = ($n1 + $n2) / 2;
            echo "<p>A média de $n1 e $n2 = $media</p>";

            ?>

        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<p>10 x $i = " . (10 * $i) . "</p>";
        }
        ?>


    </body>

</html>