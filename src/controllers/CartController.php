<?php
/**
 * CartController - Controlador mínimo (stub)
 */
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    protected $model;

    public function __construct()
    {
        $this->model = new Cart();
    }

    public function add($userId, $produtoId, $quantidade = 1)
    {
        $carrinhoId = $this->model->getOrCreate($userId);
        return $this->model->addItem($carrinhoId, $produtoId, $quantidade);
    }

    public function list($carrinhoId)
    {
        return $this->model->getItems($carrinhoId);
    }
}
