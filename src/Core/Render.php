<?php

namespace App\Core;

class Render {
    
    public static function renderView(string $cheminVue, array $variables = []): void {
        extract($variables);

        $messageFlash = SessionManager::getMessage();

        $fichier = dirname(__DIR__, 2) . "/view/" . $cheminVue . ".html.php";

        if (file_exists($fichier)) {

            require_once $fichier;

        } else {

            echo "Erreur critique : La vue [ $cheminVue ] reste introuvable au chemin : $fichier";
        }
    }
}
