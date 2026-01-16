<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Sportif;
use App\Models\Coach;

/**
 * AuthController - Gestion de l'authentification
 */
class AuthController extends Controller {
    
    /**
     * Afficher la page de connexion
     */
    public function showLogin(): void {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
        }
        
        $this->view('auth.login', [
            'title' => 'Connexion',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Traiter la connexion
     */
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->redirect('/login?error=csrf');
        }
        
        // Validation
        $validator = new Validator();
        $validator
            ->required('email', $_POST['email'] ?? '')
            ->email('email', $_POST['email'] ?? '')
            ->required('password', $_POST['password'] ?? '');
        
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            $this->redirect('/login');
        }
        
        $email = Validator::sanitize($_POST['email']);
        $password = $_POST['password'];
        
        // Tenter la connexion
        $sportif = new Sportif();
        $user = $sportif->login($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_type'] = $user['user_type'];
            
            // Rediriger selon le type
            if ($user['user_type'] === 'coach') {
                $this->redirect('/coach/dashboard');
            } else {
                $this->redirect('/sessions');
            }
        } else {
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            $this->redirect('/login');
        }
    }
    
    /**
     * Afficher la page d'inscription
     */
    public function showRegister(): void {
        if ($this->isAuthenticated()) {
            $this->redirect('/');
        }
        
        $this->view('auth.register', [
            'title' => 'Inscription',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Traiter l'inscription
     */
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->redirect('/register?error=csrf');
        }
        
        // Validation
        $validator = new Validator();
        $validator
            ->required('first_name', $_POST['first_name'] ?? '')
            ->required('last_name', $_POST['last_name'] ?? '')
            ->required('email', $_POST['email'] ?? '')
            ->email('email', $_POST['email'] ?? '')
            ->required('phone', $_POST['phone'] ?? '')
            ->required('password', $_POST['password'] ?? '')
            ->min('password', $_POST['password'] ?? '', 6)
            ->required('password_confirm', $_POST['password_confirm'] ?? '')
            ->match('password_confirm', $_POST['password_confirm'] ?? '', $_POST['password'] ?? '', 'Les mots de passe ne correspondent pas')
            ->required('user_type', $_POST['user_type'] ?? '');
        
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            $this->redirect('/register');
        }
        
        // Préparer les données
        $data = [
            'first_name' => Validator::sanitize($_POST['first_name']),
            'last_name' => Validator::sanitize($_POST['last_name']),
            'email' => Validator::sanitize($_POST['email']),
            'phone' => Validator::sanitize($_POST['phone']),
            'password' => $_POST['password']
        ];
        
        $userType = $_POST['user_type'];
        
        // Inscription selon le type
        if ($userType === 'coach') {
            $data['speciality'] = Validator::sanitize($_POST['speciality'] ?? '');
            $data['experience_years'] = intval($_POST['experience_years'] ?? 0);
            $data['description'] = Validator::sanitize($_POST['description'] ?? '');
            $data['hourly_rate'] = floatval($_POST['hourly_rate'] ?? 0);
            $data['availability'] = Validator::sanitize($_POST['availability'] ?? '');
            
            $coach = new Coach();
            $result = $coach->register($data);
        } else {
            $sportif = new Sportif();
            $result = $sportif->register($data);
        }
        
        if ($result) {
            $_SESSION['success'] = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
            $this->redirect('/login');
        } else {
            $_SESSION['error'] = 'Erreur lors de l\'inscription. Email déjà utilisé ?';
            $this->redirect('/register');
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout(): void {
        session_destroy();
        $this->redirect('/login');
    }
}