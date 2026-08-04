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

        .nav3 {
            border-bottom: 2px solid white;
            border-radius: 0;
        }

        .nav3:hover {
            border-bottom: 2px solid rgb(151, 150, 150);
        }
    span {
        color: green;
    }
    </style>

</body>
   <header>
        <h1>Meu Site</h1>
    </header>

    <nav>
        <a href="index.php">Início</a>
        <a href="pag2.php">Data</a>
        <a class="nav3" href="pag3.php">Variavel</a>
    </nav>

<?php
    $nome = "Maria";
    $idade = 22;
    $cidade = "Imperatriz-MA";
    $país = "Brasil";

    print "<p>Meu nome é <strong>$nome</strong>, tenho <strong>$idade</strong> anos e moro em <strong>$cidade</strong>. País: <strong>$país</strong>.</p>";
    ?>

<?php
const país = "Brasil";
print "<p>Eu moro no <strong> <span>$país</span></strong>.</p>";
?>

    </body>

</html>