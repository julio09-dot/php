<?php

// Inicia a sessão para acessar os dados armazenados nela
session_start();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Página 2</title>
</head>

<body>

    <?php
    // Verifica se existe um usuário armazenado na sessão
    if (isset($_SESSION["user"])) {

        // Exibe o nome do usuário
        echo "<h1>Usuário logado: " . $_SESSION["user"] . "</h1>";

    } else {

        // Mensagem exibida caso não exista usuário na sessão
        echo "<h1>Nenhum usuário está logado.</h1>";
    }
    ?>

</body>

</html>