<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Coach;

/**
 * CoachController - Gestion des coachs
 */
class CoachController extends Controller {
    
    private Coach $coachModel;
    
    public function __construct() {
        $this->coachModel = new Coach();
    }
    
    /**
     * Liste des coachs (accessible à tous)
     */
    public function index(): void {
        $coaches = $this->coachModel->getAllCoaches();
        
        $this->view('coach.list', [
            'title' => 'Nos Coachs',
            'coaches' => $coaches
        ]);
    }
    
    /**
     * Profil d'un coach (accessible à tous)
     */
    public function show(int $coachId): void {
        $coach = $this->coachModel->find($coachId);
        
        if (!$coach) {
            $this->redirect('/coaches');
        }
        
        // Récupérer les sessions du coach
        $sessions = $this->coachModel->getCoachSessions($coachId);
        
        $this->view('coach.profile', [
            'title' => 'Profil Coach',
            'coach' => $coach,
            'sessions' => $sessions
        ]);
    }
    
    /**
     * Dashboard du coach (réservé aux coachs)
     */
    public function dashboard(): void {
        $this->requireCoach();
        
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$coachData) {
            $this->redirect('/login');
        }
        
        // Récupérer les sessions du coach
        $sessions = $this->coachModel->getCoachSessions($coachData['coach_id']);
        
        // Récupérer les réservations
        $reservations = $this->coachModel->getCoachReservations($coachData['coach_id']);
        
        $this->view('coach.dashboard', [
            'title' => 'Tableau de bord Coach',
            'coach' => $coachData,
            'sessions' => $sessions,
            'reservations' => $reservations
        ]);
    }
    
    /**
     * Afficher le formulaire d'édition du profil
     */
    public function editProfile(): void {
        $this->requireCoach();
        
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$coachData) {
            $this->redirect('/login');
        }
        
        $this->view('coach.edit-profile', [
            'title' => 'Modifier mon profil',
            'coach' => $coachData,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Mettre à jour le profil du coach
     */
    public function updateProfile(): void {
        $this->requireCoach();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/coach/profile/edit');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token de sécurité invalide';
            $this->redirect('/coach/profile/edit');
        }
        
        // Validation
        $validator = new Validator();
        $validator
            ->required('first_name', $_POST['first_name'] ?? '')
            ->required('last_name', $_POST['last_name'] ?? '')
            ->required('phone', $_POST['phone'] ?? '')
            ->required('speciality', $_POST['speciality'] ?? '')
            ->numeric('experience_years', $_POST['experience_years'] ?? '')
            ->numeric('hourly_rate', $_POST['hourly_rate'] ?? '');
        
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            $this->redirect('/coach/profile/edit');
        }
        
        // Préparer les données
        $data = [
            'first_name' => Validator::sanitize($_POST['first_name']),
            'last_name' => Validator::sanitize($_POST['last_name']),
            'phone' => Validator::sanitize($_POST['phone']),
            'speciality' => Validator::sanitize($_POST['speciality']),
            'experience_years' => intval($_POST['experience_years']),
            'description' => Validator::sanitize($_POST['description'] ?? ''),
            'hourly_rate' => floatval($_POST['hourly_rate']),
            'availability' => Validator::sanitize($_POST['availability'] ?? '')
        ];
        
        // Mettre à jour
        if ($this->coachModel->updateCoachProfile($_SESSION['user_id'], $data)) {
            $_SESSION['success'] = 'Profil mis à jour avec succès';
            $_SESSION['user_name'] = $data['first_name'] . ' ' . $data['last_name'];
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour du profil';
        }
        
        $this->redirect('/coach/dashboard');
    }
    
    /**
     * Voir les réservations du coach
     */
    public function reservations(): void {
        $this->requireCoach();
        
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$coachData) {
            $this->redirect('/login');
        }
        
        $reservations = $this->coachModel->getCoachReservations($coachData['coach_id']);
        
        $this->view('coach.reservations', [
            'title' => 'Mes Réservations',
            'reservations' => $reservations
        ]);
    }
}