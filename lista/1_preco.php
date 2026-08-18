<form method="POST">
    <label>Preço do produto:</label>
    <input type="number" step="0.01" name="preco" required><br><br>

    <label>Quantidade:</label>
    <input type="number" name="quantidade" required><br><br>

    <input type="submit" value="Calcular">
</form>

<?php
if ($_POST) {
    $preco = $_POST['preco'];
    $qtd = $_POST['quantidade'];

    $total = $preco * $qtd;

    if ($total >= 200) {
        $total = $total - ($total * 0.10);
        echo "<br>Valor final com 10% de desconto: R$ " . $total;
    } else {
        echo "<br>Valor final sem desconto: R$ " . $total;
    }
}
?>