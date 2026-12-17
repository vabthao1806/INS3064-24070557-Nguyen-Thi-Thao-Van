<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ApiController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!Auth::check()) {
            $this->jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    private function jsonResponse(array $payload, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function getCategories(): void
    {
        $categories = $this->categoryModel->getAll();
        $this->jsonResponse([
            'success' => true,
            'data'    => $categories,
            'message' => 'Categories loaded'
        ]);
    }

    public function getProducts(): void
    {
        $search     = trim((string)($_GET['search'] ?? ''));
        $categoryId = (int)($_GET['category_id'] ?? 0);

        // Fetch up to 100 matching items for dynamic AJAX table
        $products = $this->productModel->getPaginated(100, 0, $search, $categoryId ?: null);
        $this->jsonResponse([
            'success' => true,
            'data'    => $products,
            'message' => count($products) . ' product(s) found'
        ]);
    }

    public function storeProduct(): void
    {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceRaw    = trim($_POST['price'] ?? '');
        $categoryRaw = trim($_POST['category_id'] ?? '');
        $categoryId  = ($categoryRaw !== '' && (int)$categoryRaw > 0) ? (int)$categoryRaw : null;

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float)$priceRaw <= 0) {
            $errors['price'] = 'Price must be a valid number greater than 0.';
        }

        $imageName = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['image'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors['image'] = 'Upload error code: ' . $file['error'];
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors['image'] = 'Image must not exceed 2 MB.';
            } else {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($file['tmp_name']);
                $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
                $allowedExts  = ['jpg', 'jpeg', 'png', 'gif'];

                if (!isset($allowedMimes[$mime]) || !in_array($ext, $allowedExts, true) || @getimagesize($file['tmp_name']) === false) {
                    $errors['image'] = 'Only valid JPEG, PNG, or GIF images are allowed.';
                } else {
                    $uploadDir = dirname(__DIR__, 2) . '/public/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }
                    $imageName = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
                    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $imageName)) {
                        $errors['image'] = 'Failed to save uploaded image.';
                    }
                }
            }
        }

        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'errors'  => $errors,
                'message' => 'Validation failed'
            ], 400);
        }

        $this->productModel->create([
            'name'        => $name,
            'description' => $description,
            'price'       => (float)$priceRaw,
            'category_id' => $categoryId,
            'image'       => $imageName,
        ]);

        // Fetch the newly created product with category_name
        $latest = $this->productModel->getPaginated(1, 0);
        $this->jsonResponse([
            'success' => true,
            'data'    => $latest[0] ?? null,
            'message' => 'Product created successfully!'
        ], 201);
    }

    public function deleteProduct(): void
    {
        $id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
        $product = $this->productModel->findById($id);

        if (!$product) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        if (!empty($product['image'])) {
            $path = dirname(__DIR__, 2) . '/public/uploads/' . basename($product['image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->productModel->delete($id);
        $this->jsonResponse([
            'success' => true,
            'data'    => ['id' => $id],
            'message' => 'Product deleted successfully!'
        ]);
    }
}