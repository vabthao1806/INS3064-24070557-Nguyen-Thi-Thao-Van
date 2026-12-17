<?php
namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function validate(array $input): array
    {
        $errors = [];
        if (trim($input['full_name'] ?? '') === '') {
            $errors[] = 'Full name is required.';
        }
        if (!filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email address is required.';
        }
        if (trim($input['phone'] ?? '') === '') {
            $errors[] = 'Phone number is required.';
        }
        return $errors;
    }

    public function index(): void
    {
        $contacts = $this->contactModel->getAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('contacts/index', [
            'pageTitle' => 'All Contacts',
            'contacts'  => $contacts,
            'flash'     => $flash,
        ]);
    }

    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle' => 'Add New Contact',
            'errors'    => [],
            'old'       => ['full_name' => '', 'email' => '', 'phone' => '', 'address' => ''],
        ]);
    }

    public function store(): void
    {
        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email'     => trim($_POST['email'] ?? ''),
            'phone'     => trim($_POST['phone'] ?? ''),
            'address'   => trim($_POST['address'] ?? ''),
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->render('contacts/create', [
                'pageTitle' => 'Add New Contact',
                'errors'    => $errors,
                'old'       => $data,
            ]);
            return;
        }

        $this->contactModel->create($data);
        $_SESSION['flash'] = 'Contact created successfully!';
        header('Location: index.php?route=/');
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $contact = $this->contactModel->findById($id);

        if (!$contact) {
            $_SESSION['flash'] = 'Contact not found.';
            header('Location: index.php?route=/');
            exit;
        }

        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'errors'    => [],
            'contact'   => $contact,
        ]);
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'id'        => $id,
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email'     => trim($_POST['email'] ?? ''),
            'phone'     => trim($_POST['phone'] ?? ''),
            'address'   => trim($_POST['address'] ?? ''),
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'pageTitle' => 'Edit Contact',
                'errors'    => $errors,
                'contact'   => $data,
            ]);
            return;
        }

        $this->contactModel->update($id, $data);
        $_SESSION['flash'] = 'Contact updated successfully!';
        header('Location: index.php?route=/');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contactModel->delete($id);
            $_SESSION['flash'] = 'Contact deleted successfully!';
        }
        header('Location: index.php?route=/');
        exit;
    }
}