<?php
$produto = $produto ?? $GLOBALS['produto'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title><?= $produto ? 'Editar Produto' : 'Adicionar Produto' ?></title>
    </head>
    <body>
        <h1><?= $produto ? 'Editar Produto' : 'Adicionar Produto' ?></h1><br><br>

        <form action="index.php?action=<?= $produto ? 'editar' : 'criar'; ?>" method="post">
            <?php if ($produto): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars($produto->getId()); ?>">
            <?php endif; ?>

            <label for="barcode">Barcode:</label><br>
            <input type="text" id="barcode" name="barcode" 
                value="<?= $produto ? htmlspecialchars($produto->getBarcode()) : ''; ?>" required><br><br>

            <label for="nome">Nome:</label><br>
            <input type="text" id="nome" name="nome" 
                value="<?= $produto ? htmlspecialchars($produto->getNome()) : ''; ?>" required><br><br>

            <label for="componentes">Componentes:</label><br>
            <textarea id="componentes" name="componentes" rows="4" cols="50"><?= $produto ? htmlspecialchars($produto->getComponentes()) : ''; ?></textarea><br><br>

            <label for="preco">Preço:</label><br>
            <input type="number" step="0.01" id="preco" name="preco" 
                value="<?= $produto ? htmlspecialchars($produto->getPreco()) : ''; ?>" required><br><br>

            <label for="custo">Custo:</label><br>
            <input type="number" step="0.01" id="custo" name="custo" 
                value="<?= $produto ? htmlspecialchars($produto->getCusto()) : ''; ?>" required><br><br>

            <label for="lucro">Lucro:</label><br>
            <input type="number" step="0.01" id="lucro" name="lucro" 
                value="<?= $produto ? htmlspecialchars($produto->getLucro()) : ''; ?>" required><br><br>

            <label for="quantidade">Quantidade:</label><br>
            <input type="number" id="quantidade" name="quantidade" 
                value="<?= $produto ? htmlspecialchars($produto->getQuantidade()) : ''; ?>" required><br><br>

            <label for="estoqueminimo">Estoque Mínimo:</label><br>
            <input type="number" id="estoqueminimo" name="estoqueminimo" 
                value="<?= $produto ? htmlspecialchars($produto->getEstoqueMinimo()) : ''; ?>" required><br><br>

            <label for="validade">Validade:</label><br>
            <input type="date" id="validade" name="validade" 
                value="<?= $produto ? htmlspecialchars($produto->getValidade()) : ''; ?>"><br><br>

            <label for="fornecedor">Fornecedor:</label><br>
            <input type="text" id="fornecedor" name="fornecedor" 
                value="<?= $produto ? htmlspecialchars($produto->getFornecedor()) : ''; ?>"><br><br>

            <button type="submit"><?= $produto ? 'Editar Produto' : 'Adicionar Produto'; ?></button>
        </form>
    </body>
</html>
