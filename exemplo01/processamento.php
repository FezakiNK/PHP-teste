<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processamento</title>
</head>
<body>
    <h1>Processamento</h1>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST['nome'];
            $sobrenome = $_POST['sobrenome'];

            echo "<p>Nome: $nome</p>";
            echo "<p>Sobrenome: $sobrenome</p>";
        } else {
            echo "<p>Nenhum dado foi enviado.</p>";
        }
        ?>
    
</body>
</html>