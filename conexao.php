<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "loja_roupas_sociais";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

echo "Conexão realizada com sucesso!";

?>