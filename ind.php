<?php
//incui um arquivo responsável pela conexão com banco de dados
include "conexao.php";

$numero1 = 20;
$numero2 = 21;

$resultado = $numero1 + $numero2;

//Montar o sql
$sql = "INSERT INTO calculo (numero1, numero2, resultado)
VALUES ($numero1, $numero2, $resultado)";

if ($conexao ->query($sql)) {
   echo "Dados salvos com sucesso!";
}else {
   echo "Erro ao salvar";
};
?>