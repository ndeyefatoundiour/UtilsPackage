<?php

namespace App\Core;

class SessionManager {

    public static function init(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, $value): void {
        self::init();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        self::init();
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool {
        self::init();
        return isset($_SESSION[$key]);
    }

    public static function unset(string $key): void {
        self::init();
        unset($_SESSION[$key]);
    }

    public static function destroy(): void {
        self::init();
        session_unset();
        session_destroy();
    }

    public static function login(array $user): void {
        self::init();
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'] ?? null;
    }

    public static function logout(): void {
        self::init();
        unset($_SESSION['user']);
        unset($_SESSION['user_id']);
        session_destroy();
    }

    public static function isConnected(): bool {
        self::init();
        return isset($_SESSION['user_id']);
    }

 
    public static function sauvegarderEtape(string $cleTableau, string $nomEtape, array $donnees): void {
        self::init();
        if (!isset($_SESSION[$cleTableau])) {
            $_SESSION[$cleTableau] = [];
        }
        $_SESSION[$cleTableau][$nomEtape] = $donnees;
    }

   
    public static function recupererEtape(string $cleTableau, string $nomEtape): array {
        self::init();
        return $_SESSION[$cleTableau][$nomEtape] ?? [];
    }

   
    public static function viderFormulaire(string $cleTableau): void {
        self::init();
        unset($_SESSION[$cleTableau]);
    }

    public static function setMessage(string $message, string $type = 'success'): void {
        self::init();
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }

    public static function getMessage(): ?array {
        self::init();
        $message = $_SESSION['message'] ?? null;
        $type = $_SESSION['message_type'] ?? null;
        if ($message) {
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            return ['message' => $message, 'type' => $type];
        }
        return null;
    }
}
