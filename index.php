<?php


require_once __DIR__ . '/vendor/autoload.php';


if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}


session_start();


use App\Core\Router;


$router = new Router();



$router->get('/', 'HomeController', 'index');


$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'showRegister');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');


$router->get('/coaches', 'CoachController', 'index');
$router->get('/coaches/{id}', 'CoachController', 'show');


$router->get('/sessions', 'SessionController', 'index');
$router->get('/sessions/{id}', 'SessionController', 'show');



$router->get('/reservations/{id}/book', 'ReservationController', 'create');
$router->post('/reservations', 'ReservationController', 'store');
$router->get('/reservations/history', 'ReservationController', 'history');
$router->get('/reservations/{id}', 'ReservationController', 'show');
$router->post('/reservations/{id}/cancel', 'ReservationController', 'cancel');


$router->get('/coach/dashboard', 'CoachController', 'dashboard');
$router->get('/coach/profile/edit', 'CoachController', 'editProfile');
$router->post('/coach/profile/update', 'CoachController', 'updateProfile');
$router->get('/coach/reservations', 'CoachController', 'reservations');


$router->get('/coach/sessions/create', 'SessionController', 'create');
$router->post('/coach/sessions/store', 'SessionController', 'store');
$router->get('/coach/sessions/{id}/edit', 'SessionController', 'edit');
$router->post('/coach/sessions/{id}/update', 'SessionController', 'update');
$router->post('/coach/sessions/{id}/delete', 'SessionController', 'delete');
$router->post('/coach/sessions/{id}/cancel', 'SessionController', 'cancel');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);