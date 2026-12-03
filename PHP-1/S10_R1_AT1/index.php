<?php

// Inicia a sessão
session_start();

// Cria o usuário na sessão
$_SESSION["user"] = "Nicollas";

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
</head>

<body>

<?php
// Inclui o cabeçalho
require_once 'header.php';
?>

<h1>Página inicial</h1>
<!-- Direciona o usuário para a página 2 -->
<a href="pg2.php">Acesse a página 2</a>

<?php
// Inclui o rodapé
require_once 'footer.php';
?>

</body>
</html>