<?php
namespace App\Models;

use App\Core\Model;

/**
 * Classe Session - Représente une séance sportive
 * Relation : Un coach a plusieurs sessions (One-to-Many)
 */
class Session extends Model {
    protected string $table = 'sessions';
    
    /**
     * Récupérer toutes les sessions disponibles
     */
    public function getAvailableSessions(): array {
        $stmt = $this->db->query("
            SELECT * FROM sessions_with_coach
            WHERE status = 'disponible' 
            AND session_date > CURRENT_TIMESTAMP
            AND places_remaining > 0
            ORDER BY session_date ASC
        ");
        
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer une session avec détails coach
     */
    public function getSessionWithCoach(int $sessionId): ?array {
        $stmt = $this->db->prepare("
            SELECT * FROM sessions_with_coach
            WHERE id = ?
        ");
        
        $stmt->execute([$sessionId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Créer une nouvelle session
     */
    public function createSession(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO sessions 
            (coach_id, title, description, sport_type, level, duration, price, 
             max_participants, session_date, location)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            RETURNING id
        ");
        
        $stmt->execute([
            $data['coach_id'],
            $data['title'],
            $data['description'],
            $data['sport_type'],
            $data['level'],
            $data['duration'],
            $data['price'],
            $data['max_participants'],
            $data['session_date'],
            $data['location']
        ]);
        
        return $stmt->fetchColumn();
    }
    
    /**
     * Mettre à jour une session
     */
    public function updateSession(int $sessionId, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE sessions 
            SET title = ?, description = ?, sport_type = ?, level = ?, 
                duration = ?, price = ?, max_participants = ?, 
                session_date = ?, location = ?
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['sport_type'],
            $data['level'],
            $data['duration'],
            $data['price'],
            $data['max_participants'],
            $data['session_date'],
            $data['location'],
            $sessionId
        ]);
    }
    
    /**
     * Annuler une session
     */
    public function cancelSession(int $sessionId): bool {
        $stmt = $this->db->prepare("UPDATE sessions SET status = 'annulé' WHERE id = ?");
        return $stmt->execute([$sessionId]);
    }
    
    /**
     * Vérifier si une session appartient à un coach
     */
    public function belongsToCoach(int $sessionId, int $coachId): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sessions WHERE id = ? AND coach_id = ?");
        $stmt->execute([$sessionId, $coachId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Rechercher des sessions
     */
    public function search(array $filters): array {
        $sql = "SELECT * FROM sessions_with_coach WHERE status = 'disponible' AND session_date > CURRENT_TIMESTAMP";
        $params = [];
        
        if (!empty($filters['sport_type'])) {
            $sql .= " AND sport_type = ?";
            $params[] = $filters['sport_type'];
        }
        
        if (!empty($filters['level'])) {
            $sql .= " AND level = ?";
            $params[] = $filters['level'];
        }
        
        if (!empty($filters['coach_id'])) {
            $sql .= " AND coach_id = (SELECT id FROM coachs WHERE user_id = ?)";
            $params[] = $filters['coach_id'];
        }
        
        $sql .= " ORDER BY session_date ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}