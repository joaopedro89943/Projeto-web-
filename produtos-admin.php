<?php
    require_once "config.inc.php";

    echo "<a href='?pg=produtos-form'>Cadastrar produto</a>";
    echo "<h1>Lista de Produtos</h1>";

    $sql = "SELECT * FROM produtos"; 
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){
        echo "<table class='table table-striped'><thead><tr><th>ID</th><th>Nome</th><th>Preço</th><th>Estoque</th><th>Opções</th></tr></thead><tbody>";
        while($dados = mysqli_fetch_array($resultado)){
            echo "<tr>";
            echo "<td>".$dados['id']."</td>";
            echo "<td>".$dados['nome']."</td>"; 
            echo "<td>R$ ".number_format($dados['preco'], 2, ',', '.')."</td>"; 
            echo "<td>".$dados['quantidade_estoque']."</td>"; 
            
            echo "<td> <a href='?pg=produtos-form-alterar&id=$dados[id]'>Editar</a>";
            // Confirmação JS (Requisito do projeto)
            echo " | <a href='?pg=produtos-excluir&id=$dados[id]' onclick=\"return confirm('Tem certeza que deseja excluir o produto #$dados[id]?');\">Excluir</a></td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    }else{
        echo "<h3>Nenhum produto cadastrado!</h3>";
    }
?>