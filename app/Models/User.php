<?php

/**
 * Model User
 * Responsável pela lógica de negócios relacionada aos usuários
 */
class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Criar um novo usuário
     */
    public function create($name, $email, $password) {
        // Verificar se o email já existe
        if ($this->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email já cadastrado!'];
        }

        // Hash da senha usando bcrypt
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $sql = "INSERT INTO {$this->table} (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Usuário cadastrado com sucesso!'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro ao cadastrar usuário: ' . $e->getMessage()];
        }

        return ['success' => false, 'message' => 'Erro ao cadastrar usuário'];
    }

    /**
     * Autenticar usuário
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Remover a senha dos dados retornados
            unset($user['password']);
            return ['success' => true, 'user' => $user];
        }

        return ['success' => false, 'message' => 'Email ou senha incorretos!'];
    }

    /**
     * Buscar usuário por email
     */
    public function findByEmail($email) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Buscar usuário por ID
     */
    public function findById($id) {
        try {
            $sql = "SELECT id, name, email, created_at FROM {$this->table} WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
}
