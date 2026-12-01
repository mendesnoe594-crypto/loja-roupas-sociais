<?php
include("conexao.php");

$sql = "SELECT * FROM Produto";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loja Online de Roupas Sociais</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
    <a href="index.php">Início</a> |
    <a href="cadastrar_produto.php">Cadastrar Produto</a>
</nav>

<hr>

    <h1>Elegance Store</h1>

<p>Sua Loja Online de Roupas Sociais</p>

    <h2>Produtos Disponíveis</h2>

    <?php
    while($produto = mysqli_fetch_assoc($resultado)){
        echo "<div class='produto'>";
echo "<h3>" . $produto['Nome_Produto'] . "</h3>";
echo "<p>Preço: " . $produto['Preco'] . " Kz</p>";
echo "<p>Cor: " . $produto['Cor'] . "</p>";
echo "<p>Tamanho: " . $produto['Tamanho'] . "</p>";
echo "</div>";
    }
    ?>

</body>
</html>
