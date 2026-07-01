<?php 
include "conexao.php";

$numero1 = 2;
$numero2 = 3;
$numero3 = 2;

$multiplicacao = $numero1 * $numero2 * $numero3;

$sql= "INSERT INTO multiplicacao (numero1, numero2, numero3, multiplicacao)
VALUES ($numero1, $numero2, $numero3, $multiplicacao)" ;

$conexao->query($sql);


?>