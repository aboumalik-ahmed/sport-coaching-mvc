<?php
namespace App\Core;

/**
 * Classe Validator - Validation des données
 */
class Validator {
    private array $errors = [];
    
    /**
     * Valider que le champ est requis
     */
    public function required(string $field, mixed $value, string $message = null): self {
        if (empty($value)) {
            $this->errors[$field][] = $message ?? "Le champ {$field} est requis";
        }
        return $this;
    }
    
    /**
     * Valider un email
     */
    public function email(string $field, string $value, string $message = null): self {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = $message ?? "Email invalide";
        }
        return $this;
    }
    
    /**
     * Valider la longueur minimale
     */
    public function min(string $field, string $value, int $min, string $message = null): self {
        if (strlen($value) < $min) {
            $this->errors[$field][] = $message ?? "Le champ {$field} doit contenir au moins {$min} caractères";
        }
        return $this;
    }
    
    /**
     * Valider la longueur maximale
     */
    public function max(string $field, string $value, int $max, string $message = null): self {
        if (strlen($value) > $max) {
            $this->errors[$field][] = $message ?? "Le champ {$field} ne doit pas dépasser {$max} caractères";
        }
        return $this;
    }
    
    /**
     * Valider que deux champs correspondent
     */
    public function match(string $field, string $value, string $matchValue, string $message = null): self {
        if ($value !== $matchValue) {
            $this->errors[$field][] = $message ?? "Les champs ne correspondent pas";
        }
        return $this;
    }
    
    /**
     * Valider un numérique
     */
    public function numeric(string $field, mixed $value, string $message = null): self {
        if (!is_numeric($value)) {
            $this->errors[$field][] = $message ?? "Le champ {$field} doit être numérique";
        }
        return $this;
    }
    
    /**
     * Vérifier si la validation a échoué
     */
    public function fails(): bool {
        return !empty($this->errors);
    }
    
    /**
     * Récupérer les erreurs
     */
    public function errors(): array {
        return $this->errors;
    }
    
    /**
     * Nettoyer les données (XSS protection)
     */
    public static function sanitize(string $data): string {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
}