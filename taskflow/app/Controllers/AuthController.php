<?php
namespace App\Controllers;

use App\Core\{Controller, Session};
use App\Repositories\UserRepository;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Session::userId()) $this->redirect('/dashboard');
        $this->view('auth/login', ['title' => 'Entrar']);
    }

    public function login(): void
    {
        $this->verifyCsrf();
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $user = (new UserRepository())->findByEmail($email);
        if (!$user || !password_verify($pass, $user->passwordHash)) {
            Session::flash('error', 'E-mail ou senha invalidos.');
            $this->redirect('/login');
        }
        Session::login($user->id, $user->name);
        $this->redirect('/dashboard');
    }

    public function showRegister(): void
    {
        if (Session::userId()) $this->redirect('/dashboard');
        $this->view('auth/register', ['title' => 'Cadastrar']);
    }

    public function register(): void
    {
        $this->verifyCsrf();
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $repo = new UserRepository();
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            Session::flash('error', 'Preencha nome, e-mail valido e senha com no minimo 6 caracteres.');
            $this->redirect('/register');
        }
        if ($repo->findByEmail($email)) {
            Session::flash('error', 'Este e-mail ja esta cadastrado.');
            $this->redirect('/register');
        }
        $id = $repo->create($name, $email, $pass);
        Session::login($id, $name);
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Session::logout();
        $this->redirect('/login');
    }
}
