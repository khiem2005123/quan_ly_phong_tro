<?php
namespace App\Controller;

use App\Core\View;
use App\Core\Csrf;
use App\Model\User;

class AuthController {
    public function registerForm(): void {
        echo View::render('auth/register');
    }

    public function register(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token không hợp lệ');
        }

        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (User::findByUsername($username)) {
            exit('Tên đăng nhập đã tồn tại');
        }

        User::create($username, $email, $password);
        header('Location: /login');
        exit;
    }

    public function loginForm(): void {
        echo View::render('auth/login');
    }

    public function login(): void {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token không hợp lệ');
        }

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $user = User::findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            exit('Sai tài khoản hoặc mật khẩu');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        header('Location: /');
        exit;
    }

    public function logout(): void {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
