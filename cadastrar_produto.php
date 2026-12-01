<?php

include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cor = $_POST["cor"];
    $tamanho = $_POST["tamanho"];
    $preco = $_POST["preco"];

    $sql = "INSERT INTO Produto
    (Nome_Produto, Cor, Tamanho, Preco, Estoque, ID_Categoria)
    VALUES
    ('$nome', '$cor', '$tamanho', '$preco', 10, 1)";

    mysqli_query($conexao, $sql);

    echo "Produto cadastrado com sucesso!";
}

?><!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Produto</title>
</head>
<body>

<h2>Cadastrar Produto</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br><br>

    Cor: <input type="text" name="cor"><br><br>

    Tamanho: <input type="text" name="tamanho"><br><br>

    Preço: <input type="number" step="0.01" name="preco"><br><br>

    <input type="submit" value="Cadastrar">
</form>

</body>
</html>

