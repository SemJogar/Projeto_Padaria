<?php 
//Essa linha inclui a definição da classe Produto, que presumivelmente está localizada em models/produto.php.
require_once __DIR__ . '/../models/produto.php';
require_once __DIR__ . '/../dao/produtoDAO.php';

class produtoController {
    public function listar() {
        $dao = new produtoDAO();
        $produtos = $dao->listar();

        // Inclui a View e passa os produtos
        require_once __DIR__ . '/../views/produtoView.php';
    }

    public function buscar() {
        $produto = null;  // Inicializa para evitar aviso na view

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Usa isset para evitar erro se 'id' não existir no POST
            if (isset($_POST['id'])) {
                $id = $_POST['id'];
                $produtodao = new produtoDAO();
                $produto = $produtodao->buscaPorId($id);
            }
        }
        $GLOBALS['produto'] = $produto;  // Disponibiliza para a view
        require_once __DIR__ . '/../views/produtoBusca.php';
    }

    public function criar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produto = new Produto();
            $produtodao = new ProdutoDAO();

            // Captura todos os campos do POST e seta no objeto produto
            $produto->setBarcode($_POST['barcode'] ?? null);
            $produto->setNome($_POST['nome'] ?? null);
            $produto->setComponentes($_POST['componentes'] ?? null);
            $produto->setPreco(isset($_POST['preco']) ? floatval($_POST['preco']) : null);
            $produto->setCusto(isset($_POST['custo']) ? floatval($_POST['custo']) : null);
            $produto->setLucro(isset($_POST['lucro']) ? floatval($_POST['lucro']) : null);
            $produto->setQuantidade(isset($_POST['quantidade']) ? intval($_POST['quantidade']) : null);
            $produto->setEstoqueMinimo(isset($_POST['estoqueminimo']) ? intval($_POST['estoqueminimo']) : null);
            $produto->setValidade($_POST['validade'] ?? null);
            $produto->setFornecedor($_POST['fornecedor'] ?? null);

            // Salva no banco
            $produtodao->salvar($produto);

            // Redireciona após salvar
            header('Location: index.php');
            exit();
        }

        // Inclui o formulário para GET ou outros métodos
        require_once __DIR__ . '/../views/produtoForm.php';
    }

    public function excluir()
    {
        $produto = new produto();
        $produtodao = new produtoDAO();
        $produto->setId($_GET['id']);
        $produtodao->excluir($produto);
        header('Location: index.php');
        exit();
    }

    public function editar()
    {
        $produtodao = new produtoDAO();
        $produto = new produto();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recebe os dados do formulário e seta no objeto produto
            $produto->setId($_POST['id'] ?? null);
            $produto->setBarcode($_POST['barcode'] ?? null);
            $produto->setNome($_POST['nome'] ?? null);
            $produto->setComponentes($_POST['componentes'] ?? null);
            $produto->setPreco(isset($_POST['preco']) ? floatval($_POST['preco']) : null);
            $produto->setCusto(isset($_POST['custo']) ? floatval($_POST['custo']) : null);
            $produto->setLucro(isset($_POST['lucro']) ? floatval($_POST['lucro']) : null);
            $produto->setQuantidade(isset($_POST['quantidade']) ? intval($_POST['quantidade']) : null);
            $produto->setEstoqueMinimo(isset($_POST['estoqueminimo']) ? intval($_POST['estoqueminimo']) : null);
            $produto->setValidade($_POST['validade'] ?? null);
            $produto->setFornecedor($_POST['fornecedor'] ?? null);

            // Atualiza o produto no banco
            $produtodao->atualizar($produto);

            // Redireciona para a listagem ou página principal
            header('Location: index.php');
            exit();

        } else {
            // Requisição GET: busca o produto pelo id para editar
            $id = $_GET['id'] ?? null;

            if (!$id) {
                // ID não fornecido, redireciona ou mostra erro
                header('Location: index.php');
                exit();
            }

            // Busca o produto no banco
            $produto = $produtodao->buscaPorId($id);

            if (!$produto) {
                // Produto não encontrado, redireciona ou mostra erro
                header('Location: index.php');
                exit();
            }

            // Passa o produto para a view
            $GLOBALS['produto'] = $produto;

            // Exibe o formulário de edição
            require_once __DIR__ . '/../views/produtoForm.php';
        }
    }

}