<?php
require_once 'index.php';

$sql = "UPDATE alunos SET nome = :nome WHERE id = :id";

$stmt = $conexao->prepare($sql);
$stmt->bindValue(":nome", "miguel");
$stmt->bindValue(":id", 1);
$stmt->execute();
?>
