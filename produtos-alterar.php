<?php
require_once "config.inc.php";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];
    $quantidade_estoque = $_POST["quantidade_estoque"];
    $id = $_POST["id"];

    $sql = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, quantidade_estoque = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdii", $nome, $descricao, $preco, $quantidade_estoque, $id);

        if(mysqli_stmt_execute($stmt)) {
            echo "<h2>Alteração de produto realizada com sucesso.</h2>";
            echo "<a href='?pg=produtos-admin'>Voltar</a>";
        } else {
            echo "<h2>Erro ao alterar produto: " . mysqli_error($conexao) . "</h2>";
            echo "<a href='?pg=produtos-admin'>Voltar</a>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<h2>Erro na preparação da query.</h2>";
        echo "<a href='?pg=produtos-admin'>Voltar</a>";
    }
} else {
    echo "<h2>Acesso negado.</h2>";
    echo "<a href='?pg=produtos-admin'>Voltar</a>";
}
?>