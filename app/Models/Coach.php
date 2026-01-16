<?php
namespace App\Models;

/**
 * Classe Coach - Hérite de User
 * Démontre : Héritage, Polymorphisme, Composition
 */
class Coach extends User {
    
    private ?int $coachId = null;
    private ?string $speciality = null;
    private ?int $experienceYears = null;
    private ?string $description = null;
    private ?float $hourlyRate = null;
    private ?string $availability = null;
    
    // Getters spécifiques Coach
    public function getCoachId(): ?int { return $this->coachId; }
    public function getSpeciality(): ?string { return $this->speciality; }
    public function getExperienceYears(): ?int { return $this->experienceYears; }
    public function getDescription(): ?string { return $this->description; }
    public function getHourlyRate(): ?float { return $this->hourlyRate; }
    public function getAvailability(): ?string { return $this->availability; }
    
    /**
     * Implémentation polymorphe de register
     */
    public function register(array $data): bool {
        try {
            $this->db->beginTransaction();
            
            // Créer l'utilisateur
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("
                INSERT INTO users (email, password, first_name, last_name, phone, user_type)
                VALUES (?, ?, ?, ?, ?, 'coach')
                RETURNING id
            ");
            
            $stmt->execute([
                $data['email'],
                $hashedPassword,
                $data['first_name'],
                $data['last_name'],
                $data['phone']
            ]);
            
            $userId = $stmt->fetchColumn();
            
            // Créer le profil coach
            $stmt = $this->db->prepare("
                INSERT INTO coachs (user_id, speciality, experience_years, description, hourly_rate, availability)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $userId,
                $data['speciality'],
                $data['experience_years'] ?? 0,
                $data['description'] ?? '',
                $data['hourly_rate'] ?? 0,
                $data['availability'] ?? ''
            ]);
            
            $this->db->commit();
            return true;
            
        } catch (\PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Récupérer tous les coachs avec leurs infos
     */
    public function getAllCoaches(): array {
        $stmt = $this->db->query("
            SELECT 
                c.id AS coach_id,
                u.id AS user_id,
                u.first_name,
                u.last_name,
                u.email,
                u.phone,
                c.speciality,
                c.experience_years,
                c.description,
                c.hourly_rate,
                c.availability,
                COUNT(DISTINCT s.id) AS sessions_count
            FROM coachs c
            JOIN users u ON c.user_id = u.id
            LEFT JOIN sessions s ON c.id = s.coach_id
            WHERE u.is_active = TRUE
            GROUP BY c.id, u.id
            ORDER BY u.first_name
        ");
        
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer un coach par son user_id
     */
    public function getCoachByUserId(int $userId): ?array {
        $stmt = $this->db->prepare("
            SELECT 
                c.id AS coach_id,
                u.id AS user_id,
                u.first_name,
                u.last_name,
                u.email,
                u.phone,
                c.speciality,
                c.experience_years,
                c.description,
                c.hourly_rate,
                c.availability
            FROM coachs c
            JOIN users u ON c.user_id = u.id
            WHERE u.id = ?
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Mettre à jour le profil coach
     */
    public function updateCoachProfile(int $userId, array $data): bool {
        try {
            $this->db->beginTransaction();
            
            // Mettre à jour users
            $this->updateProfile($userId, $data);
            
            // Mettre à jour coachs
            $stmt = $this->db->prepare("
                UPDATE coachs 
                SET speciality = ?, experience_years = ?, description = ?, 
                    hourly_rate = ?, availability = ?
                WHERE user_id = ?
            ");
            
            $stmt->execute([
                $data['speciality'],
                $data['experience_years'],
                $data['description'],
                $data['hourly_rate'],
                $data['availability'],
                $userId
            ]);
            
            $this->db->commit();
            return true;
            
        } catch (\PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Récupérer les sessions d'un coach
     */
    public function getCoachSessions(int $coachId): array {
        $stmt = $this->db->prepare("
            SELECT 
                s.*,
                COUNT(r.id) AS participants_count,
                s.max_participants - COUNT(r.id) AS places_remaining
            FROM sessions s
            LEFT JOIN reservations r ON s.id = r.session_id AND r.status = 'confirmée'
            WHERE s.coach_id = ?
            GROUP BY s.id
            ORDER BY s.session_date DESC
        ");
        
        $stmt->execute([$coachId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer les réservations des sessions du coach
     */
    public function getCoachReservations(int $coachId): array {
        $stmt = $this->db->prepare("
            SELECT 
                r.id,
                r.reservation_date,
                r.status,
                r.notes,
                s.title AS session_title,
                s.session_date,
                s.location,
                u.first_name || ' ' || u.last_name AS sportif_name,
                u.email AS sportif_email,
                u.phone AS sportif_phone
            FROM reservations r
            JOIN sessions s ON r.session_id = s.id
            JOIN users u ON r.sportif_id = u.id
            WHERE s.coach_id = ?
            ORDER BY r.reservation_date DESC
        ");
        
        $stmt->execute([$coachId]);
        return $stmt->fetchAll();
    }
}