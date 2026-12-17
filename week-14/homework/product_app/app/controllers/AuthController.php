<?php
namespace App\Controllers;

use App\Core\RateLimiter;
use App\Core\Auth;
use App\Models\UserModel;

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    public function showLogin(): void
    {
        Auth::requireGuest();
        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'activeNav'  => 'login',
            'errors'     => [],
            'identifier' => '',
        ]);
    }

    public function login(): void
    {
        Auth::requireGuest();
        $limiter = new RateLimiter();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $minutesLeft = $limiter->isBlocked($ip);
        if ($minutesLeft !== null) {
            $this->render('auth/login', [
                'pageTitle'  => 'Login',
                'activeNav'  => 'login',
                'errors'     => ["Too many login attempts. Please try again in {$minutesLeft} minute(s)."],
                'identifier' => trim($_POST['identifier'] ?? ''),
            ]);
            return;
        }

        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';
        $remember   = isset($_POST['remember_me']);

        $errors = [];
        if ($identifier === '' || $password === '') {
            $errors[] = 'Please enter both username/email and password.';
        }

        if (empty($errors)) {
            $user = $this->userModel->findByUsernameOrEmail($identifier);
            if ($user && password_verify($password, $user['password'])) {
                $limiter->clear($ip);
                Auth::login($user, $remember);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Welcome back, ' . $user['username'] . '!'];
                header('Location: index.php?route=/');
                exit;
            }
            $limiter->recordFailure($ip);
            $errors[] = 'Invalid username/email or password.';
        }

        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'activeNav'  => 'login',
            'errors'     => $errors,
            'identifier' => $identifier,
        ]);
    }

    public function showRegister(): void
    {
        Auth::requireGuest();
        $this->render('auth/register', [
            'pageTitle' => 'Register',
            'activeNav' => 'register',
            'errors'    => [],
            'old'       => ['username' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        Auth::requireGuest();
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $errors = [];
        if ($username === '' || strlen($username) < 3 || strlen($username) > 50 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = 'Username must be 3–50 characters (letters, numbers, underscores only).';
        } elseif ($this->userModel->existsByUsername($username)) {
            $errors[] = 'Username is already taken.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->userModel->existsByEmail($email)) {
            $errors[] = 'Email address is already registered.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        } elseif ($password !== $confirm) {
            $errors[] = 'Password confirmation does not match.';
        }

        if (!empty($errors)) {
            $this->render('auth/register', [
                'pageTitle' => 'Register',
                'activeNav' => 'register',
                'errors'    => $errors,
                'old'       => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create($username, $email, $hashed);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Registration successful! Please log in with your new account.'];
        header('Location: index.php?route=/login');
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        $_SESSION['flash'] = ['type' => 'info', 'msg' => 'You have been logged out safely.'];
        header('Location: index.php?route=/login');
        exit;
    }
}