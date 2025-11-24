<?php
/**
 * Ponto de entrada da aplicação
 * Biblioteca MVC - Sistema de Gerenciamento de Livros
 */

// Carregar configurações
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/ControllerFactory.php';
require_once __DIR__ . '/../config/Router.php';

// Carregar Models
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Book.php';

// Obter a action da URL (padrão: showLogin)
$action = $_GET['action'] ?? 'showLogin';

// Criar o router e despachar a requisição
$router = new Router();
$router->dispatch($action);
