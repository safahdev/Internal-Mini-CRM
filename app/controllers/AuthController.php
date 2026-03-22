<?php
// app/controllers/AuthController.php

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }
        render('auth/login');
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
        }

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        $errors = [];
        if (empty($email))    $errors[] = 'Email wajib diisi.';
        if (empty($password)) $errors[] = 'Password wajib diisi.';

        if (!$errors) {
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                setFlash('success', 'Selamat datang kembali, ' . $user['name'] . '! 👋');
                redirect('/dashboard');
            } else {
                $errors[] = 'Email atau password salah.';
            }
        }

        render('auth/login', ['errors' => $errors, 'email' => $email]);
    }

    public function logout(): void
    {
        session_destroy();
        redirect('/login');
    }
}
