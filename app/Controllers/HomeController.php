<?php
namespace App\Controllers;

use App\Core\Controller;

/**
 * HomeController - Page d'accueil
 */
class HomeController extends Controller {
    
    /**
     * Page d'accueil
     */
    public function index(): void {
        $this->view('home.index', [
            'title' => 'Accueil - Sport & Coaching'
        ]);
    }
}