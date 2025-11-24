<?php

/**
 * Controller User
 * Gerencia as requisições relacionadas aos usuários
 */
class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Exibir formulário de registro
     */
    public function showRegister() {
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    /**
     * Processar registro
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validações
        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Todos os campos são obrigatórios!';
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Email inválido!';
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'A senha deve ter pelo menos 6 caracteres!';
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'As senhas não coincidem!';
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
            exit;
        }

        // Criar usuário
        $result = $this->userModel->create($name, $email, $password);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
            header('Location: ' . BASE_URL . '/index.php?action=showLogin');
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: ' . BASE_URL . '/index.php?action=showRegister');
        }
        exit;
    }

    /**
     * Exibir formulário de login
     */
    public function showLogin() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    /**
     * Processar login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?action=showLogin');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Email e senha são obrigatórios!';
            header('Location: ' . BASE_URL . '/index.php?action=showLogin');
            exit;
        }

        $result = $this->userModel->authenticate($email, $password);

        if ($result['success']) {
            $_SESSION['user'] = $result['user'];
            $_SESSION['success'] = 'Login realizado com sucesso!';
            header('Location: ' . BASE_URL . '/index.php?action=dashboard');
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: ' . BASE_URL . '/index.php?action=showLogin');
        }
        exit;
    }

    /**
     * Realizar logout
     */
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?action=showLogin');
        exit;
    }

    /**
     * Exibir dashboard
     */
    public function dashboard() {
        $this->checkAuth();
        require_once __DIR__ . '/../Views/dashboard.php';
    }

    /**
     * Verificar se o usuário está autenticado
     */
    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = 'Você precisa estar logado para acessar esta página!';
            header('Location: ' . BASE_URL . '/index.php?action=showLogin');
            exit;
        }
    }
}
