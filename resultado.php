<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>
<body>
    <section>
        <?php 

        $_numero = $_GET["numero"];

        $_antecessor = $_numero - 1;
        $_sucessor = $_numero + 1;

        echo("<p>O número escolhido foi " . $_numero);

        echo("<p>O antecessor é " . $_antecessor);
        echo("<p>O sucessor é " . $_sucessor);
        ?>
    </section>
    <a href="javascript:history.go(-1)"><p id="voltar">Voltar</p></a>
</body>
</html>