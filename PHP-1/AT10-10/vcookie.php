<?php 
setcookie("empresa", $_POST["empresa"], time() + 3600);


if(isset($_COOKIE["empresa"])) {
    echo "Nome da Empresa: " . $_COOKIE["empresa"]."<br>";
    echo "Cookie Criado com sucesso!<br>.";
} else {
    echo "Nome da empresa ainda não foi Setado.<br>";
}
echo"<pre>";
var_dump($_COOKIE);
?>