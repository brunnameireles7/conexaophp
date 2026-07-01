<?php 
include "conexao.php";

$numero1 = 6;
$numero2 = 1;
$numero3 = 1;
 
$subtracao= $numero1 - $numero2 - $numero3;

$sql = "INSERT INTO subtracao (numero1, numero2, numero3, subtracao)
VALUES ($numero1, $numero2, $numero3, $subtracao)";

$conexao->query($sql);

?>