<?php
namespace App\Models;

use App\Core\Model;

/**
 * Classe Reservation - Gestion des réservations
 * Relation : Many-to-Many entre Sportifs et Sessions
 */
class Reservation extends Model {
    protected string $table = 'reservations';
    
    /**
     * Créer une réservation
     */
    public function createReservation(int $sessionId, int $sportifId, ?string $notes = null): bool {
        try {
            $this->db->beginTransaction();
            
            // Vérifier la disponibilité
            $stmt = $this->db->prepare("SELECT check_session_availability(?)");
            $stmt->execute([$sessionId]);
            $available = $stmt->fetchColumn();
            
            if (!$available) {
                $this->db->rollBack();
                return false;
            }
            
            // Créer la réservation
            $stmt = $this->db->prepare("
                INSERT INTO reservations (session_id, sportif_id, notes)
                VALUES (?, ?, ?)
            ");
            
            $result = $stmt->execute([$sessionId, $sportifId, $notes]);
            
            $this->db->commit();
            return $result;
            
        } catch (\PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Récupérer une réservation avec détails
     */
    public function getReservationDetails(int $reservationId): ?array {
        $stmt = $this->db->prepare("
            SELECT 
                r.*,
                s.title AS session_title,
                s.sport_type,
                s.session_date,
                s.location,
                u.first_name || ' ' || u.last_name AS sportif_name
            FROM reservations r
            JOIN sessions s ON r.session_id = s.id
            JOIN users u ON r.sportif_id = u.id
            WHERE r.id = ?
        ");
        
        $stmt->execute([$reservationId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Annuler une réservation
     */
    public function cancelReservation(int $reservationId): bool {
        $stmt = $this->db->prepare("UPDATE reservations SET status = 'annulée' WHERE id = ?");
        return $stmt->execute([$reservationId]);
    }
    
    /**
     * Marquer une réservation comme complétée
     */
    public function completeReservation(int $reservationId): bool {
        $stmt = $this->db->prepare("UPDATE reservations SET status = 'complétée' WHERE id = ?");
        return $stmt->execute([$reservationId]);
    }
    
    /**
     * Vérifier si un sportif a déjà réservé une session
     */
    public function hasReserved(int $sessionId, int $sportifId): bool {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM reservations 
            WHERE session_id = ? AND sportif_id = ? AND status != 'annulée'
        ");
        $stmt->execute([$sessionId, $sportifId]);
        return $stmt->fetchColumn() > 0;
    }
}