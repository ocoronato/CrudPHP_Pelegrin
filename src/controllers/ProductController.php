<?php
/**
 * ProductController - Controlador mínimo (stub)
 */
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    protected $model;

    public function __construct()
    {
        $this->model = new Product();
    }

    public function create($data)
    {
        foreach ($data as $k => $v) {
            $this->model->$k = $v;
        }
        return $this->model->create();
    }

    public function readByUser($userId)
    {
        return $this->model->getByUser($userId);
    }
}
