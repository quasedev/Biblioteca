<?php

/**
 * Model Book
 * Responsável pela lógica de negócios relacionada aos livros
 */
class Book {
    private $db;
    private $table = 'books';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Criar um novo livro
     */
    public function create($userId, $data) {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, title, author, isbn, year_published, genre, description, status) 
                    VALUES (:user_id, :title, :author, :isbn, :year_published, :genre, :description, :status)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':isbn', $data['isbn']);
            $stmt->bindParam(':year_published', $data['year_published'], PDO::PARAM_INT);
            $stmt->bindParam(':genre', $data['genre']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':status', $data['status']);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Livro adicionado com sucesso!'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro ao adicionar livro: ' . $e->getMessage()];
        }

        return ['success' => false, 'message' => 'Erro ao adicionar livro'];
    }

    /**
     * Buscar todos os livros de um usuário
     */
    public function findAllByUser($userId) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Buscar livro por ID
     */
    public function findById($id, $userId) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Atualizar livro
     */
    public function update($id, $userId, $data) {
        try {
            $sql = "UPDATE {$this->table} 
                    SET title = :title, author = :author, isbn = :isbn, 
                        year_published = :year_published, genre = :genre, 
                        description = :description, status = :status 
                    WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':isbn', $data['isbn']);
            $stmt->bindParam(':year_published', $data['year_published'], PDO::PARAM_INT);
            $stmt->bindParam(':genre', $data['genre']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':status', $data['status']);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Livro atualizado com sucesso!'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro ao atualizar livro: ' . $e->getMessage()];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar livro'];
    }

    /**
     * Deletar livro
     */
    public function delete($id, $userId) {
        try {
            $sql = "DELETE FROM {$this->table} WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Livro removido com sucesso!'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro ao remover livro: ' . $e->getMessage()];
        }

        return ['success' => false, 'message' => 'Erro ao remover livro'];
    }

    /**
     * Contar livros por status
     */
    public function countByStatus($userId) {
        try {
            $sql = "SELECT status, COUNT(*) as total FROM {$this->table} 
                    WHERE user_id = :user_id GROUP BY status";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetchAll();
            $counts = ['lido' => 0, 'lendo' => 0, 'quero_ler' => 0];
            
            foreach ($result as $row) {
                $counts[$row['status']] = $row['total'];
            }
            
            return $counts;
        } catch (PDOException $e) {
            return ['lido' => 0, 'lendo' => 0, 'quero_ler' => 0];
        }
    }
}
