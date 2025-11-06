<h2>Cadastro de Produtos</h2>
<form action="?pg=produtos-cadastro" method="post">
    
    <label>Nome:</label>
    <input type="text" name="nome" required><br>

    <label>Descrição:</label>
    <textarea name="descricao"></textarea><br>

    <label>Preço:</label>
    <input type="number" name="preco" step="0.01" min="0" required><br>

    <label>Estoque:</label>
    <input type="number" name="quantidade_estoque" min="0" required><br>

    <input type="submit" value="Cadastrar produto">
</form>