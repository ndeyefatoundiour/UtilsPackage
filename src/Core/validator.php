<?php

namespace App\Core;

class Validator {
    
    public static function validerChampsObligatoires(array $donnees, array $listeChamps, array &$erreurs): void {
        foreach ($listeChamps as $champ) {
            if (!isset($donnees[$champ]) || trim((string)$donnees[$champ]) === '') {
                $erreurs[$champ] = "Le champ [ $champ ] est obligatoire.";
            }
        }
    }

   
    public static function validerEmail(string $email, string $nomChamp, array &$erreurs): void {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[$nomChamp] = "Le format de l'adresse e-mail est invalide.";
        }
    }

  
    public static function validerTelephone(string $telephone, string $nomChamp, array &$erreurs): void {
        $nettoye = str_replace(' ', '', $telephone);
        if (preg_match('/^(?:\+221|00221)?(7[0678]\d{7}|33\d{7})$/', $nettoye) !== 1) {
            $erreurs[$nomChamp] = "Le numéro de téléphone est invalide (Ex: 771234567).";
        }
    }

    
    public static function validerTexteSeul(string $valeur, string $nomChamp, array &$erreurs): void {
        if (preg_match('/^[a-zA-ZÀ-ÿ\s\-\']{2,50}$/', trim($valeur)) !== 1) {
            $erreurs[$nomChamp] = "Ce champ ne doit contenir que des lettres (entre 2 et 50 caractères).";
        }
    }

    
    public static function validerEntierPositif($valeur, string $nomChamp, array &$erreurs): void {
        if (filter_var($valeur, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
            $erreurs[$nomChamp] = "Sélection invalide.";
        }
    }

    
    public static function validerDateNaissance(string $date, string $nomChamp, array &$erreurs): void {
        $timestamp = strtotime($date);
        if (!$timestamp || $timestamp > time()) {
            $erreurs[$nomChamp] = "La date de naissance est invalide ou ne peut pas être dans le futur.";
        }
    }

}
