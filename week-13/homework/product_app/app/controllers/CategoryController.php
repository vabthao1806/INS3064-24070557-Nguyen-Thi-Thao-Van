<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->categoryModel = new CategoryModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    public function index(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('categories/index', [
            'pageTitle'  => 'Categories',
            'activeNav'  => 'categories',
            'categories' => $categories,
            'flash'      => $flash,
        ]);
    }

    public function create(): void
    {
        $this->render('categories/create', [
            'pageTitle' => 'Add Category',
            'activeNav' => 'categories',
            'errors'    => [],
            'old'       => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Category name is required.';
        }

        if (!empty($errors)) {
            $this->render('categories/create', [
                'pageTitle' => 'Add Category',
                'activeNav' => 'categories',
                'errors'    => $errors,
                'old'       => $data,
            ]);
            return;
        }

        $this->categoryModel->create($data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Category created successfully!'];
        header('Location: index.php?route=/categories');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Category not found.'];
            header('Location: index.php?route=/categories');
            exit;
        }

        $this->render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'activeNav' => 'categories',
            'errors'    => [],
            'category'  => $category,
        ]);
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Category name is required.';
        }

        if (!empty($errors)) {
            $this->render('categories/edit', [
                'pageTitle' => 'Edit Category',
                'activeNav' => 'categories',
                'errors'    => $errors,
                'category'  => $data,
            ]);
            return;
        }

        $this->categoryModel->update($id, $data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Category updated successfully!'];
        header('Location: index.php?route=/categories');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->categoryModel->delete($id);
            $_SESSION['flash'] = [
                'type' => 'success',
                'msg'  => 'Category deleted. Any linked products are now marked as Uncategorized (ON DELETE SET NULL).'
            ];
        }
        header('Location: index.php?route=/categories');
        exit;
    }
}