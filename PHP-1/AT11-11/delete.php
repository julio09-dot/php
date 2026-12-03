<?php
require_once 'index.php';
$id = 1;
$sql = "DELETE FROM alunos WHERE id = :id";

$stmt = $conexao->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

echo "Registro $id deletado.";







?>