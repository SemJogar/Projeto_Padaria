<?php
$produto = $produto ?? $GLOBALS['produto'] ?? null;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Busca por Id</title>
    </head>
    <body>
        <h1>Busca por Id</h1><br><br>

        <form action="index.php?action=buscar" method="post">
            <label for="id">Id:</label>
            <input type="text" id="id" name="id"
                value="<?php echo $produto ? htmlspecialchars($produto->getId()) : ''; ?>" required>
            <button type="submit">Buscar</button>
        </form>

        <?php if ($produto): ?>
            <p><strong>Produto encontrado:</strong></p>
            <ul>
                <li>ID: <?php echo htmlspecialchars($produto->getId()); ?></li>
                <li>Barcode: <?php echo htmlspecialchars($produto->getBarcode()); ?></li>
                <li>Nome: <?php echo htmlspecialchars($produto->getNome()); ?></li>
                <li>Componentes: <?php echo nl2br(htmlspecialchars($produto->getComponentes())); ?></li>
                <li>Preço: R$ <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></li>
                <li>Custo: R$ <?php echo number_format($produto->getCusto(), 2, ',', '.'); ?></li>
                <li>Lucro: R$ <?php echo number_format($produto->getLucro(), 2, ',', '.'); ?></li>
                <li>Quantidade: <?php echo htmlspecialchars($produto->getQuantidade()); ?></li>
                <li>Estoque Mínimo: <?php echo htmlspecialchars($produto->getEstoqueMinimo()); ?></li>
                <li>Validade: <?php echo htmlspecialchars($produto->getValidade()); ?></li>
                <li>Fornecedor: <?php echo htmlspecialchars($produto->getFornecedor()); ?></li>
            </ul>
        <?php elseif (isset($GLOBALS['produto']) && $GLOBALS['produto'] === null): ?>
            <p><strong>Produto não encontrado.</strong></p>
        <?php endif; ?>
    </body>
</html>
