<?php
require_once "config.inc.php";

$id = $_GET['id'];

$sql = "SELECT * FROM produtos WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($resultado) > 0){
        $produto = mysqli_fetch_array($resultado);
?>

<h2>Alteração de Produtos</h2>
<form action="?pg=produtos-alterar" method="post">
    <input type="hidden" name="id" value="<?=$produto['id']?>"> 

    <label>Nome:</label>
    <input type="text" name="nome" value="<?=$produto['nome']?>" required><br>

    <label>Descrição:</label>
    <textarea name="descricao"><?=$produto['descricao']?></textarea><br>

    <label>Preço:</label>
    <input type="number" name="preco" step="0.01" min="0" value="<?=$produto['preco']?>" required><br>

    <label>Estoque:</label>
    <input type="number" name="quantidade_estoque" min="0" value="<?=$produto['quantidade_estoque']?>" required><br>

    <input type="submit" value="Alterar produto">
</form>

<?php
    } else {
        echo "<h2>Nenhum produto encontrado!</h2>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<h2>Erro na preparação da query.</h2>";
}
?>