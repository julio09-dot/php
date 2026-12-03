<?php
require_once 'index.php';

$id = 2;

$sql = "SELECT nome, nasc, turma, ativo FROM alunos WHERE id = :id";

$stmt = $conexao->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();

$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Aluno: {$aluno['nome']}<br> Turma: {$aluno['turma']}";
?>