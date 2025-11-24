<?php

/**
 * Controller Book
 * Gerencia as requisições relacionadas aos livros
 */
class BookController {
    private $bookModel;

    public function __construct() {
        $this->bookModel = new Book();
    }

    /**
     * Listar todos os livros
     */
    public function index() {
        $this->checkAuth();
        $userId = $_SESSION['user']['id'];
        $books = $this->bookModel->findAllByUser($userId);
        require_once __DIR__ . '/../Views/books/index.php';
    }

    /**
     * Exibir formulário de criação
     */
    public function create() {
        $this->checkAuth();
        require_once __DIR__ . '/../Views/books/create.php';
    }

    /**
     * Processar criação de livro
     */
    public function store() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'author' => trim($_POST['author'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'year_published' => $_POST['year_published'] ?? null,
            'genre' => trim($_POST['genre'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status' => $_POST['status'] ?? 'quero_ler'
        ];

        // Validações
        if (empty($data['title']) || empty($data['author'])) {
            $_SESSION['error'] = 'Título e autor são obrigatórios!';
            header('Location: ' . BASE_URL . '/index.php?action=createBook');
            exit;
        }

        $result = $this->bookModel->create($userId, $data);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: ' . BASE_URL . '/index.php?action=books');
        exit;
    }

    /**
     * Exibir formulário de edição
     */
    public function edit() {
        $this->checkAuth();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $book = $this->bookModel->findById($id, $userId);

        if (!$book) {
            $_SESSION['error'] = 'Livro não encontrado!';
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        require_once __DIR__ . '/../Views/books/edit.php';
    }

    /**
     * Processar atualização de livro
     */
    public function update() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'author' => trim($_POST['author'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'year_published' => $_POST['year_published'] ?? null,
            'genre' => trim($_POST['genre'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'status' => $_POST['status'] ?? 'quero_ler'
        ];

        // Validações
        if (empty($data['title']) || empty($data['author'])) {
            $_SESSION['error'] = 'Título e autor são obrigatórios!';
            header('Location: ' . BASE_URL . '/index.php?action=editBook&id=' . $id);
            exit;
        }

        $result = $this->bookModel->update($id, $userId, $data);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: ' . BASE_URL . '/index.php?action=books');
        exit;
    }

    /**
     * Deletar livro
     */
    public function delete() {
        $this->checkAuth();

        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '/index.php?action=books');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $result = $this->bookModel->delete($id, $userId);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: ' . BASE_URL . '/index.php?action=books');
        exit;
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
