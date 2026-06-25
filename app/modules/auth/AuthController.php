<?php

class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }

        $this->authView('auth/views/login', ['title' => 'Login']);
    }

    public function authenticate(): void
    {
        verify_csrf();

        $model = new AuthModel();
        $user = $model->findByEmail($_POST['email'] ?? '');

        if (!$user || !password_verify($_POST['password'] ?? '', $user['password'])) {
            flash('error', 'Email atau password salah.');
            $this->redirect('/login');
        }

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role_id' => (int)$user['role_id'],
            'role_slug' => $user['role_slug'],
            'role_name' => $user['role_name'],
        ];

        $_SESSION['permissions'] = Permission::loadForUser((int)$user['id']);

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ' . url('/login'));
        exit;
    }
}
