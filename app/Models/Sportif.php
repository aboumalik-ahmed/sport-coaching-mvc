<?php
namespace App\Models;

/**
 * Classe Sportif - Hérite de User
 * Démontre : Héritage, Polymorphisme
 */
class Sportif extends User {
    
    /**
     * Implémentation polymorphe de register
     */
    public function register(array $data): bool {
        try {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $stmt = $this->db->prepare("
                INSERT INTO users (email, password, first_name, last_name, phone, user_type)
                VALUES (?, ?, ?, ?, ?, 'sportif')
            ");
            
            return $stmt->execute([
                $data['email'],
                $hashedPassword,
                $data['first_name'],
                $data['last_name'],
                $data['phone']
            ]);
        } catch (\PDOException $e) {
            return false;
        }
    }
    
    /**
     * Récupérer les réservations d'un sportif
     */
    public function getReservations(int $sportifId): array {
        $stmt = $this->db->prepare("
            SELECT 
                r.id,
                r.reservation_date,
                r.status,
                r.notes,
                s.title AS session_title,
                s.sport_type,
                s.level,
                s.duration,
                s.price,
                s.session_date,
                s.location,
                u.first_name || ' ' || u.last_name AS coach_name,
                c.speciality AS coach_speciality
            FROM reservations r
            JOIN sessions s ON r.session_id = s.id
            JOIN coachs co ON s.coach_id = co.id
            JOIN users u ON co.user_id = u.id
            WHERE r.sportif_id = ?
            ORDER BY r.reservation_date DESC
        ");
        
        $stmt->execute([$sportifId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifier si le sportif a déjà réservé une session
     */
    public function hasReserved(int $sportifId, int $sessionId): bool {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM reservations 
            WHERE sportif_id = ? AND session_id = ? AND status = 'confirmée'
        ");
        $stmt->execute([$sportifId, $sessionId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Annuler une réservation
     */
    public function cancelReservation(int $reservationId, int $sportifId): bool {
        $stmt = $this->db->prepare("
            UPDATE reservations 
            SET status = 'annulée' 
            WHERE id = ? AND sportif_id = ?
        ");
        return $stmt->execute([$reservationId, $sportifId]);
    }
}