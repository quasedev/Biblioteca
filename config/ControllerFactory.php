<?php

/**
 * ControllerFactory
 * Design Pattern: Factory
 * Responsável por criar instâncias dos controllers
 */
class ControllerFactory {
    
    /**
     * Criar um controller baseado no nome
     * 
     * @param string $controllerName Nome do controller
     * @return object Instância do controller
     * @throws Exception Se o controller não existir
     */
    public static function create($controllerName) {
        // Definir o caminho do arquivo do controller
        $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';
        
        // Verificar se o arquivo existe
        if (!file_exists($controllerFile)) {
            throw new Exception("Controller '{$controllerName}' não encontrado!");
        }
        
        // Incluir o arquivo do controller
        require_once $controllerFile;
        
        // Verificar se a classe existe
        if (!class_exists($controllerName)) {
            throw new Exception("Classe '{$controllerName}' não encontrada!");
        }
        
        // Retornar uma nova instância do controller
        return new $controllerName();
    }
    
    /**
     * Verificar se um controller existe
     * 
     * @param string $controllerName Nome do controller
     * @return bool
     */
    public static function exists($controllerName) {
        $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';
        return file_exists($controllerFile) && class_exists($controllerName);
    }
}
