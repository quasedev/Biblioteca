<?php

/**
 * Router
 * Gerencia as rotas e despacha para os controllers apropriados
 */
class Router {
    private $routes = [];
    
    /**
     * Construtor - Define as rotas da aplicação
     */
    public function __construct() {
        // Rotas de autenticação
        $this->routes = [
            'showLogin' => ['controller' => 'UserController', 'method' => 'showLogin'],
            'login' => ['controller' => 'UserController', 'method' => 'login'],
            'showRegister' => ['controller' => 'UserController', 'method' => 'showRegister'],
            'register' => ['controller' => 'UserController', 'method' => 'register'],
            'logout' => ['controller' => 'UserController', 'method' => 'logout'],
            'dashboard' => ['controller' => 'UserController', 'method' => 'dashboard'],
            
            // Rotas de livros (CRUD)
            'books' => ['controller' => 'BookController', 'method' => 'index'],
            'createBook' => ['controller' => 'BookController', 'method' => 'create'],
            'storeBook' => ['controller' => 'BookController', 'method' => 'store'],
            'editBook' => ['controller' => 'BookController', 'method' => 'edit'],
            'updateBook' => ['controller' => 'BookController', 'method' => 'update'],
            'deleteBook' => ['controller' => 'BookController', 'method' => 'delete'],
        ];
    }
    
    /**
     * Despachar requisição para o controller apropriado
     */
    public function dispatch($action) {
        // Se não houver action, redirecionar para login
        if (empty($action)) {
            $action = 'showLogin';
        }
        
        // Verificar se a rota existe
        if (!isset($this->routes[$action])) {
            $this->notFound();
            return;
        }
        
        $route = $this->routes[$action];
        
        try {
            // Usar Factory Pattern para criar o controller
            $controller = ControllerFactory::create($route['controller']);
            $method = $route['method'];
            
            // Verificar se o método existe no controller
            if (!method_exists($controller, $method)) {
                throw new Exception("Método '{$method}' não encontrado no controller '{$route['controller']}'!");
            }
            
            // Executar o método
            $controller->$method();
            
        } catch (Exception $e) {
            $this->error($e->getMessage());
        }
    }
    
    /**
     * Página não encontrada
     */
    private function notFound() {
        http_response_code(404);
        echo "<!DOCTYPE html>
        <html lang='pt-BR'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>404 - Página não encontrada</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                }
                .error-container {
                    text-align: center;
                }
                h1 { font-size: 72px; margin: 0; }
                p { font-size: 24px; }
                a {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: white;
                    color: #667eea;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h1>404</h1>
                <p>Página não encontrada!</p>
                <a href='" . BASE_URL . "/index.php'>Voltar ao Início</a>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Página de erro
     */
    private function error($message) {
        http_response_code(500);
        echo "<!DOCTYPE html>
        <html lang='pt-BR'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Erro</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                }
                .error-container {
                    text-align: center;
                    max-width: 600px;
                    padding: 20px;
                }
                h1 { font-size: 48px; margin: 0; }
                p { font-size: 18px; margin: 20px 0; }
                .error-message {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 15px;
                    border-radius: 5px;
                    margin: 20px 0;
                }
                a {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: white;
                    color: #667eea;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h1>Erro!</h1>
                <p>Ocorreu um erro ao processar sua requisição:</p>
                <div class='error-message'>" . htmlspecialchars($message) . "</div>
                <a href='" . BASE_URL . "/index.php'>Voltar ao Início</a>
            </div>
        </body>
        </html>";
    }
}
