<?php
namespace App\Core;

/**
 * Classe Controller - Contrôleur de base
 */
abstract class Controller {
    
    /**
     * Charger une vue
     */
    protected function view(string $view, array $data = []): void {
        extract($data);
        
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Vue introuvable : " . $view);
        }
    }
    
    /**
     * Redirection
     */
    protected function redirect(string $path): void {
        $baseUrl = rtrim(getenv('APP_URL') ?: 'http://localhost/sport-coaching-mvc', '/');
        header("Location: {$baseUrl}{$path}");
        exit;
    }
    
    /**
     * Retourner du JSON
     */
    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Vérifier si l'utilisateur est connecté
     */
    protected function isAuthenticated(): bool {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Vérifier si l'utilisateur est un coach
     */
    protected function isCoach(): bool {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'coach';
    }
    
    /**
     * Vérifier si l'utilisateur est un sportif
     */
    protected function isSportif(): bool {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'sportif';
    }
    
    /**
     * Middleware : Protéger une route (nécessite connexion)
     */
    protected function requireAuth(): void {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
    }
    
    /**
     * Middleware : Nécessite d'être coach
     */
    protected function requireCoach(): void {
        $this->requireAuth();
        if (!$this->isCoach()) {
            $this->redirect('/');
        }
    }
    
    /**
     * Middleware : Nécessite d'être sportif
     */
    protected function requireSportif(): void {
        $this->requireAuth();
        if (!$this->isSportif()) {
            $this->redirect('/');
        }
    }
    
    /**
     * Générer un token CSRF
     */
    protected function generateCsrfToken(): string {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Vérifier le token CSRF
     */
    protected function verifyCsrfToken(string $token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}