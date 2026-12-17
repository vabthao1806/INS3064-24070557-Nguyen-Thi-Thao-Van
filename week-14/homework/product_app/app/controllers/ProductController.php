<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function handleImageUpload(?array $file, array &$errors): ?string
    {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload failed with error code: ' . $file['error'];
            return null;
        }

        // Max 2 MB
        if ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image size must not exceed 2 MB.';
            return null;
        }

        // Validate real MIME type via finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
        ];

        if (@getimagesize($file['tmp_name']) === false) {
    $errors[] = 'Uploaded file is not a valid image.';
    return null;
}

        // Validate extension as well
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!isset($allowedMimes[$mimeType]) || !in_array($ext, $allowedExts, true)) {
            $errors[] = 'Invalid image format. Only JPEG, PNG, and GIF files are allowed.';
            return null;
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mimeType];
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $safeName)) {
            $errors[] = 'Failed to save uploaded image to server.';
            return null;
        }

        return $safeName;
    }

    private function removeOldImage(?string $filename): void
    {
        if ($filename) {
            $path = dirname(__DIR__, 2) . '/public/uploads/' . basename($filename);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function index(): void
    {
        $perPage    = 10;
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $search     = trim((string)($_GET['search'] ?? ''));
        $categoryId = (int)($_GET['category_id'] ?? 0);

        $totalItems = $this->productModel->countFiltered($search, $categoryId ?: null);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        $products   = $this->productModel->getPaginated($perPage, $offset, $search, $categoryId ?: null);
        $categories = $this->categoryModel->getAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('products/index', [
            'pageTitle'   => 'Products',
            'activeNav'   => 'products',
            'products'    => $products,
            'categories'  => $categories,
            'search'      => $search,
            'categoryId'  => $categoryId,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $totalItems,
            'flash'       => $flash,
        ]);
    }

    public function create(): void
    {
        $this->render('products/create', [
            'pageTitle'  => 'Add New Product',
            'activeNav'  => 'products',
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'old'        => ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''],
        ]);
    }

    public function store(): void
    {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceRaw    = trim($_POST['price'] ?? '');
        $categoryRaw = trim($_POST['category_id'] ?? '');
        $categoryId  = ($categoryRaw !== '' && (int)$categoryRaw > 0) ? (int)$categoryRaw : null;

        $errors = [];
        if ($name === '') {
            $errors[] = 'Product name is required.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float)$priceRaw <= 0) {
            $errors[] = 'Price must be a valid number greater than 0.';
        }

        $imageName = $this->handleImageUpload($_FILES['image'] ?? null, $errors);

        if (!empty($errors)) {
            $this->render('products/create', [
                'pageTitle'  => 'Add New Product',
                'activeNav'  => 'products',
                'categories' => $this->categoryModel->getAll(),
                'errors'     => $errors,
                'old'        => [
                    'name'        => $name,
                    'description' => $description,
                    'price'       => $priceRaw,
                    'category_id' => $categoryRaw,
                ],
            ]);
            return;
        }

        $this->productModel->create([
            'name'        => $name,
            'description' => $description,
            'price'       => (float)$priceRaw,
            'category_id' => $categoryId,
            'image'       => $imageName,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Product created successfully!'];
        header('Location: index.php?route=/');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if (!$product) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Product not found.'];
            header('Location: index.php?route=/');
            exit;
        }

        $this->render('products/edit', [
            'pageTitle'  => 'Edit Product',
            'activeNav'  => 'products',
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'product'    => $product,
        ]);
    }

    public function update(): void
    {
        $id      = (int)($_POST['id'] ?? 0);
        $current = $this->productModel->findById($id);

        if (!$current) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Product not found.'];
            header('Location: index.php?route=/');
            exit;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceRaw    = trim($_POST['price'] ?? '');
        $categoryRaw = trim($_POST['category_id'] ?? '');
        $categoryId  = ($categoryRaw !== '' && (int)$categoryRaw > 0) ? (int)$categoryRaw : null;

        $errors = [];
        if ($name === '') {
            $errors[] = 'Product name is required.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float)$priceRaw <= 0) {
            $errors[] = 'Price must be a valid number greater than 0.';
        }

        $newImage = $this->handleImageUpload($_FILES['image'] ?? null, $errors);

        if (!empty($errors)) {
            $this->render('products/edit', [
                'pageTitle'  => 'Edit Product',
                'activeNav'  => 'products',
                'categories' => $this->categoryModel->getAll(),
                'errors'     => $errors,
                'product'    => [
                    'id'          => $id,
                    'name'        => $name,
                    'description' => $description,
                    'price'       => $priceRaw,
                    'category_id' => $categoryRaw,
                    'image'       => $current['image'],
                ],
            ]);
            return;
        }

        $finalImage = $current['image'];
        if ($newImage !== null) {
            $this->removeOldImage($current['image']);
            $finalImage = $newImage;
        }

        $this->productModel->update($id, [
            'name'        => $name,
            'description' => $description,
            'price'       => (float)$priceRaw,
            'category_id' => $categoryId,
            'image'       => $finalImage,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Product updated successfully!'];
        header('Location: index.php?route=/');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product) {
            $this->removeOldImage($product['image']);
            $this->productModel->delete($id);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Product deleted successfully!'];
        }

        header('Location: index.php?route=/');
        exit;
    }
}