<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <div style="width: 50%; margin:auto; text-align:center; border:lpx solid black; border-radius:5px;">
    
</body>
</html>

<?php
require_once 'index.php';

$sql = "SELECT * FROM alunos";

$stmt = $conexao->prepare($sql);
$stmt->execute();

$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($alunos as $aluno){
    echo "ID: {$aluno['id']}<br>";
    echo "Nome: {$aluno['nome']}<br>";
    echo "Nascimento: {$aluno['nasc']}<br>";
    echo "Turma: {$aluno['turma']}<br>";
    echo "Ativo: {$aluno['ativo']}<br>";
    echo "<hr>";
}
?>