<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->userModel = new UserModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    public function profile(): void
    {
        $user = Auth::user();
        $this->render('user/profile', [
            'pageTitle' => 'My Profile',
            'activeNav' => 'profile',
            'user'      => $user,
            'errors'    => [],
        ]);
    }

    public function updateProfile(): void
    {
        $user = Auth::user();
        $newEmail = trim($_POST['email'] ?? '');

        $errors = [];
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->userModel->existsByEmail($newEmail, (int)$user['id'])) {
            $errors[] = 'This email is already in use by another account.';
        }

        if (!empty($errors)) {
            $user['email'] = $newEmail;
            $this->render('user/profile', [
                'pageTitle' => 'My Profile',
                'activeNav' => 'profile',
                'user'      => $user,
                'errors'    => $errors,
            ]);
            return;
        }

        $this->userModel->updateEmail((int)$user['id'], $newEmail);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Email address updated successfully!'];
        header('Location: index.php?route=/profile');
        exit;
    }

    public function showChangePassword(): void
    {
        $this->render('user/change-password', [
            'pageTitle' => 'Change Password',
            'activeNav' => 'profile',
            'errors'    => [],
        ]);
    }

    public function changePassword(): void
    {
        $user            = Auth::user();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (!password_verify($currentPassword, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        if (strlen($newPassword) < 8) {
            $errors[] = 'New password must be at least 8 characters long.';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'New password confirmation does not match.';
        }

        if (!empty($errors)) {
            $this->render('user/change-password', [
                'pageTitle' => 'Change Password',
                'activeNav' => 'profile',
                'errors'    => $errors,
            ]);
            return;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword((int)$user['id'], $newHash);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password changed successfully!'];
        header('Location: index.php?route=/profile');
        exit;
    }
}