<?php
    require_once __DIR__ . '/../util/conexao.php';
    require_once __DIR__ . '/../models/produto.php';
    class produtoDAO{
        //o listar está com as () vazias,
        //pois não necessita de parametro para funcionar
        public function listar()
        {
            $conn = conexao::getConexao();
            $conn->set_charset("utf8mb4");
                //no caso, produtos é a tabela
                //query() serve para executar ações direto no banco de dados
                $result = $conn->query("SELECT id, barcode, nome, componentes, preco, custo, lucro, quantidade, estoqueminimo, validade, fornecedor FROM produtos");
                //na linha abaixo, $produtos é uma array recém criada
                //feita para receber os valores do banco de dados;
                $produtos = [];
                while ($row = $result->fetch_assoc()){
                    $produto = new Produto();
                    $produto->setId($row['id']);
                    $produto->setBarcode($row['barcode']);
                    $produto->setNome($row['nome']);
                    $produto->setComponentes($row['componentes']);
                    $produto->setPreco($row['preco']);
                    $produto->setCusto($row['custo']);
                    $produto->setLucro($row['lucro']);
                    $produto->setQuantidade($row['quantidade']);
                    $produto->setEstoqueMinimo($row['estoqueminimo']);
                    $produto->setValidade($row['validade']);
                    $produto->setFornecedor($row['fornecedor']);

                    $produtos[] = $produto;
                }
            $conn->close();
            return $produtos;
        }
        
        public function salvar(produto $produto)
        {
            $conn = conexao::getConexao();
            $conn->set_charset("utf8mb4");

            $stmt = $conn->prepare("INSERT INTO produtos (barcode, nome, componentes, preco, custo, lucro, quantidade, estoqueminimo, validade, fornecedor) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param(
                "sssddddiss",
                $produto->getBarcode(),
                $produto->getNome(),
                $produto->getComponentes(),
                $produto->getPreco(),
                $produto->getCusto(),
                $produto->getLucro(),
                $produto->getQuantidade(),
                $produto->getEstoqueMinimo(),
                $produto->getValidade(),
                $produto->getFornecedor()
            );

            $stmt->execute();
            $stmt->close();
            $conn->close();
        }

        public function excluir(produto $produto)
        {
            $conn = conexao::getConexao();
            $conn->set_charset("utf8mb4");
                $stmt = $conn->prepare("DELETE FROM produtos WHERE id=?");
                $stmt->bind_param("i", $produto->getId());
                $stmt->execute();
                $stmt->close();
            $conn->close();
        }

        public function atualizar(produto $produto)
        {
            $conn = conexao::getConexao();
            $conn->set_charset("utf8mb4");

            $stmt = $conn->prepare("
                UPDATE produtos SET
                    barcode = ?,
                    nome = ?,
                    componentes = ?,
                    preco = ?,
                    custo = ?,
                    lucro = ?,
                    quantidade = ?,
                    estoqueminimo = ?,
                    validade = ?,
                    fornecedor = ?
                WHERE id = ?
            ");

            // Bind params: 
            // s = string, i = int, d = double (float)
            // barcode pode ser bigint mas aqui bindamos como string para evitar problemas
            $stmt->bind_param(
                "sssdddiissi",
                $produto->getBarcode(),
                $produto->getNome(),
                $produto->getComponentes(),
                $produto->getPreco(),
                $produto->getCusto(),
                $produto->getLucro(),
                $produto->getQuantidade(),
                $produto->getEstoqueMinimo(),
                $produto->getValidade(),
                $produto->getFornecedor(),
                $produto->getId()
            );

            $stmt->execute();
            $stmt->close();
            $conn->close();
        }


        public function buscaPorId($id)
        {
            $conn = conexao::getConexao();
            $conn->set_charset("utf8mb4");
            $stmt = $conn->prepare("SELECT id, barcode, nome, componentes, preco, custo, lucro, quantidade, estoqueminimo, validade, fornecedor FROM produtos WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $produto = new produto();
                $produto->setId($row['id']);
                $produto->setBarcode($row['barcode']);
                $produto->setNome($row['nome']);
                $produto->setComponentes($row['componentes']);
                $produto->setPreco($row['preco']);
                $produto->setCusto($row['custo']);
                $produto->setLucro($row['lucro']);
                $produto->setQuantidade($row['quantidade']);
                $produto->setEstoqueMinimo($row['estoqueminimo']);
                $produto->setValidade($row['validade']);
                $produto->setFornecedor($row['fornecedor']);
            } else {
                $produto = null;
            }

            $stmt->close();
            $conn->close();

            return $produto;
        }
    }

