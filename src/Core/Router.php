<?php

namespace App\Core;

class Router {
    
    private array $routes = [];

    public function __construct(){
        $this->routes = [
            '/' => [
                'controller' => '',
                'action' => ''
            ]
        ];
    }

    public function redirection(): void {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        if (!isset($this->routes[$uri])) {
            http_response_code(404);
            echo "Page introuvable";
            exit;
        }

        $controller = $this->routes[$uri]['controller'];
        $action = $this->routes[$uri]['action'];

        $filePath = dirname(__DIR__, 4) . "/src/controller/$controller.php";

        if (file_exists($filePath))  {
            
            require_once $filePath;

            $fullControllerClass = $controller;
            if (!class_exists($fullControllerClass) && class_exists("App\\Controller\\" . $controller)) {
                $fullControllerClass = "App\\Controller\\" . $controller;
            }

            if (class_exists($fullControllerClass)) {

                $controllerInstance = new $fullControllerClass();

                if (method_exists($controllerInstance, $action)) {
                    $controllerInstance->$action();
                    
                } else {
                    http_response_code(500);
                    echo "Erreur : La méthode '$action' est introuvable dans le contrôleur '$controller'.";
                }

            } else {
                http_response_code(404);
                echo "Erreur : La classe '$controller' est introuvable.";
            }

        } else {
            http_response_code(404);
            echo "Erreur : Le fichier du contrôleur est introuvable à l'emplacement : " . htmlspecialchars($filePath);
        }
    }
}
