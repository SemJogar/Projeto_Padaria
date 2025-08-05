<?php
class produto
{
    private $id;
    private $barcode;
    private $nome;
    private $componentes;
    private $preco;
    private $custo;
    private $lucro;
    private $quantidade;
    private $estoqueminimo;
    private $validade;
    private $fornecedor;


    //toda vez que você for usar a função 'produto'
    //você sempre tem que passar os dois parametros, exemplo:
    //produto("2", "teste")
    //logo estamos dizendo que ambos os parametros são vazios
    //para evitar erros quando user o produto();
    public function __construct($id = null, $barcode = null, $nome = null, $componentes = null,
    $preco = null, $custo = null, $lucro = null, $quantidade = null, $estoqueminimo = null,
    $validade = null, $fornecedor = null) {
        $this->id = $id;
        $this->barcode = $barcode;
        $this->nome = $nome;
        $this->componentes = $componentes;
        $this->preco = $preco;
        $this->custo = $custo;
        $this->lucro = $lucro;
        $this->quantidade = $quantidade;
        $this->estoqueminimo = $estoqueminimo;
        $this->validade = $validade;
        $this->fornecedor = $fornecedor;
    }

    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }

    public function getBarcode() {
        return $this->barcode;
    }
    public function setBarcode($barcode) {
        $this->barcode = $barcode;
    }

    public function getNome() {
        return $this->nome;
    }
    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getComponentes() {
        return $this->componentes;
    }
    public function setComponentes($componentes) {
        $this->componentes = $componentes;
    }

    public function getPreco() {
        return $this->preco;
    }
    public function setPreco($preco) {
        $this->preco = $preco;
    }
    
    public function getCusto() {
        return $this->custo;
    }
    public function setCusto($custo) {
        $this->custo = $custo;
    }

    public function getLucro() {
        return $this->lucro;
    }
    public function setLucro($lucro) {
        $this->lucro = $lucro;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }
    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function getEstoqueMinimo() {
        return $this->estoqueminimo;
    }
    public function setEstoqueMinimo($estoqueminimo) {
        $this->estoqueminimo = $estoqueminimo;
    }

    public function getValidade() {
        return $this->validade;
    }
    public function setValidade($validade) {
        $this->validade = $validade;
    }

    public function getFornecedor() {
        return $this->fornecedor;
    }
    public function setFornecedor($fornecedor) {
        $this->fornecedor = $fornecedor;
    }
}