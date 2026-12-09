<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);
    }

    public function index(): void
    {
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== ''
            ? (int)$_GET['category_id'] : null;

        $categories = $this->productModel->getCategories();
        $products = $this->productModel->getAll($categoryId);
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);

        require __DIR__ . '/../views/products/index.php';
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);

        if ($name === '' || $price === false || $price < 0 ||
            $quantity === false || $quantity < 0 ||
            $categoryId === false || !$this->productModel->categoryExists((int)$categoryId)) {
            $_SESSION['message'] = 'Vui lòng nhập đầy đủ và đúng thông tin sản phẩm.';
        } else {
            $this->productModel->create($name, (float)$price, (int)$quantity, (int)$categoryId);
            $_SESSION['message'] = 'Thêm sản phẩm thành công!';
        }

        header('Location: index.php');
        exit;
    }

    public function destroy(): void
    {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id !== false && $id > 0) {
            $this->productModel->delete((int)$id);
            $_SESSION['message'] = 'Đã xóa sản phẩm.';
        } else {
            $_SESSION['message'] = 'Mã sản phẩm không hợp lệ.';
        }

        header('Location: index.php');
        exit;
    }
}
