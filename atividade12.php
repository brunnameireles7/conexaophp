<?php 
include "conexao.php";

$numero1 = 3;
$numero2 = 3;

$soma = $numero1 + $numero2;

$sql = "INSERT INTO soma (numero1, numero2, soma)
VALUES ($numero1, $numero2, $soma)";

$conexao->query($sql);


?>