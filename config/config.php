<?php
// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca_mvc');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações da aplicação
define('BASE_URL', 'http://localhost/biblioteca-mvc/public');

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
