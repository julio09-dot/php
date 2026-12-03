<?php
require_once 'index.php';

$sql = "INSERT INTO alunos (nome, nasc, turma, ativo) VALUES (:nome, :nasc, :turma, :ativo)";

$stmt = $conexao->prepare($sql);
$stmt->bindValue(":nome","Nicollas");
$stmt->bindValue(":nasc","2009-07-25");
$stmt->bindValue(":turma","I1D35");
$stmt->bindValue(":ativo","true");

$stmt->execute();
echo "Aluno cadastrado com sucesso!";


?>
