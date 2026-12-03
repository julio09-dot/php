<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <label type="senha">Senha:</label>
    <input type="password" name="senha">
    <input type="submit" value="Quebrar">
    <br>
    <?php
$senha = $_POST["senha"]; 
$atual = 0;
while ($atual != $senha){
    echo "Procurando senha: $atual \n <br>";
    $atual++;
    echo "$atual \n <br>";
}

?>
    
    
</body>
</html>