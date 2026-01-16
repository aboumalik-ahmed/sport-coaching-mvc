<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Session;
use App\Models\Coach;

/**
 * SessionController - Gestion des séances sportives
 */
class SessionController extends Controller {
    
    private Session $sessionModel;
    private Coach $coachModel;
    
    public function __construct() {
        $this->sessionModel = new Session();
        $this->coachModel = new Coach();
    }
    
    /**
     * Liste des sessions disponibles (accessible à tous)
     */
    public function index(): void {
        // Récupérer les filtres
        $filters = [];
        if (!empty($_GET['sport_type'])) {
            $filters['sport_type'] = Validator::sanitize($_GET['sport_type']);
        }
        if (!empty($_GET['level'])) {
            $filters['level'] = Validator::sanitize($_GET['level']);
        }
        if (!empty($_GET['coach'])) {
            $filters['coach_id'] = intval($_GET['coach']);
        }
        
        // Récupérer les sessions
        if (!empty($filters)) {
            $sessions = $this->sessionModel->search($filters);
        } else {
            $sessions = $this->sessionModel->getAvailableSessions();
        }
        
        // Récupérer les coachs pour le filtre
        $coaches = $this->coachModel->getAllCoaches();
        
        $this->view('session.list', [
            'title' => 'Séances disponibles',
            'sessions' => $sessions,
            'coaches' => $coaches,
            'filters' => $filters
        ]);
    }
    
    /**
     * Détails d'une session
     */
    public function show(int $sessionId): void {
        $session = $this->sessionModel->getSessionWithCoach($sessionId);
        
        if (!$session) {
            $this->redirect('/sessions');
        }
        
        $this->view('session.details', [
            'title' => $session['title'],
            'session' => $session
        ]);
    }
    
    /**
     * Afficher le formulaire de création de session (coach uniquement)
     */
    public function create(): void {
        $this->requireCoach();
        
        $this->view('session.create', [
            'title' => 'Créer une séance',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Enregistrer une nouvelle session
     */
    public function store(): void {
        $this->requireCoach();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/coach/sessions/create');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token de sécurité invalide';
            $this->redirect('/coach/sessions/create');
        }
        
        // Validation
        $validator = new Validator();
        $validator
            ->required('title', $_POST['title'] ?? '')
            ->required('sport_type', $_POST['sport_type'] ?? '')
            ->required('level', $_POST['level'] ?? '')
            ->required('duration', $_POST['duration'] ?? '')
            ->numeric('duration', $_POST['duration'] ?? '')
            ->required('price', $_POST['price'] ?? '')
            ->numeric('price', $_POST['price'] ?? '')
            ->required('max_participants', $_POST['max_participants'] ?? '')
            ->numeric('max_participants', $_POST['max_participants'] ?? '')
            ->required('session_date', $_POST['session_date'] ?? '')
            ->required('location', $_POST['location'] ?? '');
        
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            $this->redirect('/coach/sessions/create');
        }
        
        // Récupérer le coach_id
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$coachData) {
            $_SESSION['error'] = 'Profil coach introuvable';
            $this->redirect('/coach/dashboard');
        }
        
        // Préparer les données
        $data = [
            'coach_id' => $coachData['coach_id'],
            'title' => Validator::sanitize($_POST['title']),
            'description' => Validator::sanitize($_POST['description'] ?? ''),
            'sport_type' => Validator::sanitize($_POST['sport_type']),
            'level' => Validator::sanitize($_POST['level']),
            'duration' => intval($_POST['duration']),
            'price' => floatval($_POST['price']),
            'max_participants' => intval($_POST['max_participants']),
            'session_date' => $_POST['session_date'],
            'location' => Validator::sanitize($_POST['location'])
        ];
        
        // Créer la session
        $sessionId = $this->sessionModel->createSession($data);
        
        if ($sessionId) {
            $_SESSION['success'] = 'Séance créée avec succès';
            $this->redirect('/coach/dashboard');
        } else {
            $_SESSION['error'] = 'Erreur lors de la création de la séance';
            $this->redirect('/coach/sessions/create');
        }
    }
    
    /**
     * Afficher le formulaire d'édition
     */
    public function edit(int $sessionId): void {
        $this->requireCoach();
        
        $session = $this->sessionModel->find($sessionId);
        
        if (!$session) {
            $this->redirect('/coach/dashboard');
        }
        
        // Vérifier que la session appartient au coach
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$this->sessionModel->belongsToCoach($sessionId, $coachData['coach_id'])) {
            $_SESSION['error'] = 'Vous n\'avez pas accès à cette séance';
            $this->redirect('/coach/dashboard');
        }
        
        $this->view('session.edit', [
            'title' => 'Modifier la séance',
            'session' => $session,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Mettre à jour une session
     */
    public function update(int $sessionId): void {
        $this->requireCoach();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/coach/sessions/' . $sessionId . '/edit');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token de sécurité invalide';
            $this->redirect('/coach/sessions/' . $sessionId . '/edit');
        }
        
        // Vérifier que la session appartient au coach
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$this->sessionModel->belongsToCoach($sessionId, $coachData['coach_id'])) {
            $_SESSION['error'] = 'Vous n\'avez pas accès à cette séance';
            $this->redirect('/coach/dashboard');
        }
        
        // Validation
        $validator = new Validator();
        $validator
            ->required('title', $_POST['title'] ?? '')
            ->required('sport_type', $_POST['sport_type'] ?? '')
            ->required('level', $_POST['level'] ?? '')
            ->required('duration', $_POST['duration'] ?? '')
            ->numeric('duration', $_POST['duration'] ?? '')
            ->required('price', $_POST['price'] ?? '')
            ->numeric('price', $_POST['price'] ?? '')
            ->required('max_participants', $_POST['max_participants'] ?? '')
            ->numeric('max_participants', $_POST['max_participants'] ?? '')
            ->required('session_date', $_POST['session_date'] ?? '')
            ->required('location', $_POST['location'] ?? '');
        
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            $this->redirect('/coach/sessions/' . $sessionId . '/edit');
        }
        
        // Préparer les données
        $data = [
            'title' => Validator::sanitize($_POST['title']),
            'description' => Validator::sanitize($_POST['description'] ?? ''),
            'sport_type' => Validator::sanitize($_POST['sport_type']),
            'level' => Validator::sanitize($_POST['level']),
            'duration' => intval($_POST['duration']),
            'price' => floatval($_POST['price']),
            'max_participants' => intval($_POST['max_participants']),
            'session_date' => $_POST['session_date'],
            'location' => Validator::sanitize($_POST['location'])
        ];
        
        // Mettre à jour
        if ($this->sessionModel->updateSession($sessionId, $data)) {
            $_SESSION['success'] = 'Séance mise à jour avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour';
        }
        
        $this->redirect('/coach/dashboard');
    }
    
    /**
     * Supprimer une session
     */
    public function delete(int $sessionId): void {
        $this->requireCoach();
        
        // Vérifier que la session appartient au coach
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$this->sessionModel->belongsToCoach($sessionId, $coachData['coach_id'])) {
            $this->json(['success' => false, 'message' => 'Accès refusé'], 403);
        }
        
        if ($this->sessionModel->delete($sessionId)) {
            $_SESSION['success'] = 'Séance supprimée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression';
        }
        
        $this->redirect('/coach/dashboard');
    }
    
    /**
     * Annuler une session
     */
    public function cancel(int $sessionId): void {
        $this->requireCoach();
        
        // Vérifier que la session appartient au coach
        $coachData = $this->coachModel->getCoachByUserId($_SESSION['user_id']);
        
        if (!$this->sessionModel->belongsToCoach($sessionId, $coachData['coach_id'])) {
            $_SESSION['error'] = 'Accès refusé';
            $this->redirect('/coach/dashboard');
        }
        
        if ($this->sessionModel->cancelSession($sessionId)) {
            $_SESSION['success'] = 'Séance annulée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de l\'annulation';
        }
        
        $this->redirect('/coach/dashboard');
    }
}