<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Reservation;
use App\Models\Session;
use App\Models\Sportif;

/**
 * ReservationController - Gestion des réservations
 */
class ReservationController extends Controller {
    
    private Reservation $reservationModel;
    private Session $sessionModel;
    private Sportif $sportifModel;
    
    public function __construct() {
        $this->reservationModel = new Reservation();
        $this->sessionModel = new Session();
        $this->sportifModel = new Sportif();
    }
    
    /**
     * Afficher le formulaire de réservation
     */
    public function create(int $sessionId): void {
        $this->requireSportif();
        
        $session = $this->sessionModel->getSessionWithCoach($sessionId);
        
        if (!$session) {
            $_SESSION['error'] = 'Séance introuvable';
            $this->redirect('/sessions');
        }
        
        // Vérifier si déjà réservé
        if ($this->reservationModel->hasReserved($sessionId, $_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vous avez déjà réservé cette séance';
            $this->redirect('/sessions/' . $sessionId);
        }
        
        // Vérifier la disponibilité
        if ($session['places_remaining'] <= 0) {
            $_SESSION['error'] = 'Séance complète';
            $this->redirect('/sessions/' . $sessionId);
        }
        
        $this->view('reservation.create', [
            'title' => 'Réserver une séance',
            'session' => $session,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Enregistrer une réservation
     */
    public function store(): void {
        $this->requireSportif();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sessions');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token de sécurité invalide';
            $this->redirect('/sessions');
        }
        
        $sessionId = intval($_POST['session_id'] ?? 0);
        $notes = Validator::sanitize($_POST['notes'] ?? '');
        
        if ($sessionId <= 0) {
            $_SESSION['error'] = 'Séance invalide';
            $this->redirect('/sessions');
        }
        
        // Vérifier si déjà réservé
        if ($this->reservationModel->hasReserved($sessionId, $_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vous avez déjà réservé cette séance';
            $this->redirect('/sessions/' . $sessionId);
        }
        
        // Créer la réservation
        if ($this->reservationModel->createReservation($sessionId, $_SESSION['user_id'], $notes)) {
            $_SESSION['success'] = 'Réservation effectuée avec succès !';
            $this->redirect('/reservations/history');
        } else {
            $_SESSION['error'] = 'Erreur lors de la réservation. Séance peut-être complète.';
            $this->redirect('/sessions/' . $sessionId);
        }
    }
    
    /**
     * Historique des réservations du sportif
     */
    public function history(): void {
        $this->requireSportif();
        
        $reservations = $this->sportifModel->getReservations($_SESSION['user_id']);
        
        $this->view('reservation.history', [
            'title' => 'Mes Réservations',
            'reservations' => $reservations
        ]);
    }
    
    /**
     * Annuler une réservation
     */
    public function cancel(int $reservationId): void {
        $this->requireSportif();
        
        // Vérifier que la réservation appartient au sportif
        $reservation = $this->reservationModel->find($reservationId);
        
        if (!$reservation || $reservation['sportif_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Réservation introuvable';
            $this->redirect('/reservations/history');
        }
        
        if ($this->sportifModel->cancelReservation($reservationId, $_SESSION['user_id'])) {
            $_SESSION['success'] = 'Réservation annulée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de l\'annulation';
        }
        
        $this->redirect('/reservations/history');
    }
    
    /**
     * Détails d'une réservation
     */
    public function show(int $reservationId): void {
        $this->requireAuth();
        
        $reservation = $this->reservationModel->getReservationDetails($reservationId);
        
        if (!$reservation) {
            $_SESSION['error'] = 'Réservation introuvable';
            $this->redirect('/');
        }
        
        // Vérifier les permissions
        if ($this->isSportif() && $reservation['sportif_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Accès refusé';
            $this->redirect('/');
        }
        
        $this->view('reservation.details', [
            'title' => 'Détails de la réservation',
            'reservation' => $reservation
        ]);
    }
}