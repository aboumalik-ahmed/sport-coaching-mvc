<?php
namespace App\Models;

use App\Core\Model;

/**
 * Classe abstraite User - Classe parent pour Sportif et Coach
 * Démontre : Abstraction, Encapsulation, Héritage
 */
abstract class User extends Model {
    protected string $table = 'users';
    
    // Propriétés encapsulées
    protected int $id;
    protected string $email;
    protected string $firstName;
    protected string $lastName;
    protected string $phone;
    protected string $userType;
    protected bool $isActive;
    
    // Getters
    public function getId(): int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string { return $this->lastName; }
    public function getFullName(): string { return $this->firstName . ' ' . $this->lastName; }
    public function getPhone(): string { return $this->phone; }
    public function getUserType(): string { return $this->userType; }
    public function isActive(): bool { return $this->isActive; }
    
    // Setters
    public function setId(int $id): void { $this->id = $id; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setFirstName(string $firstName): void { $this->firstName = $firstName; }
    public function setLastName(string $lastName): void { $this->lastName = $lastName; }
    public function setPhone(string $phone): void { $this->phone = $phone; }
    public function setUserType(string $userType): void { $this->userType = $userType; }
    public function setIsActive(bool $isActive): void { $this->isActive = $isActive; }
    
    /**
     * Méthode abstraite - doit être implémentée par les classes enfants
     */
    abstract public function register(array $data): bool;
    
    /**
     * Connexion utilisateur
     */
    public function login(string $email, string $password): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND is_active = TRUE");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return null;
    }
    
    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfile(int $userId, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET first_name = ?, last_name = ?, phone = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['phone'],
            $userId
        ]);
    }
    
    /**
     * Changer le mot de passe
     */
    public function changePassword(int $userId, string $newPassword): bool {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashedPassword, $userId]);
    }
}