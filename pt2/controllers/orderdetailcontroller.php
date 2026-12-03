<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    private function redirectToOrder($orderNum) {
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . rawurlencode($orderNum));
        exit;
    }

    private function redirectToOrders() {
        header("Location: " . BASE_URL . "ordercontroller/index");
        exit;
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            $this->redirectToOrders();
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            $this->redirectToOrders();
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['current_order_num'] = $orderNum;

        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {
        $data     = $_POST;
        $orderNum = $data['order_num'] ?? '';   

        if ($orderNum === '') {
            $this->redirectToOrders();
        }

        $this->detailModel->create($data);

        $this->redirectToOrder($orderNum);
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            $this->redirectToOrders();
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        $data     = $_POST;
        $orderNum = $data['order_num'] ?? '';

        if ($orderNum === '') {
            $this->redirectToOrders();
        }

        $this->detailModel->update($data);

        $this->redirectToOrder($orderNum);
    }

    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            $this->redirectToOrders();
        }

        $this->detailModel->delete($id);

        $this->redirectToOrder($detail['fld_order_num']);
    }
}

?>