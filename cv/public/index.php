<?php
// Calculate base URL
$baseDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($baseDir, '/');
define('BASE_URL', $baseUrl === '/' ? '' : $baseUrl);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader
require_once __DIR__ . '/autoloader.php';

use app\core\Router; // Fix capitalization here

// Calculate request path
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove script path from request URI
if (strpos($request_uri, $script_name) === 0) {
    $request_uri = substr($request_uri, strlen($script_name));
}

// Remove query string
$request_uri = explode('?', $request_uri, 2)[0];
$url = trim($request_uri, '/');

// Initialize router
$router = new Router(); // Fix capitalization here

$router->get('', function() {
    header('Location: ' . BASE_URL . '/login');
    exit();
});

// ============= Authentication =============
$router->get('', 'AuthController@redirectToLogin');
$router->get('login', 'AuthController@login');
$router->post('login', 'AuthController@login');
$router->get('register', 'AuthController@register');
$router->post('register', 'AuthController@register');
$router->get('logout', 'AuthController@logout');

// ============= Applicant Routes =============
$router->get('applicant/dashboard', 'applicant\DashboardController@index');
$router->get('applicant/profile', 'applicant\ProfileController@index');
$router->post('applicant/profile/update', 'applicant\ProfileController@update');
$router->get('applicant/cv', 'applicant\CVController@index');
$router->post('applicant/cv/upload', 'applicant\CVController@upload');
$router->get('applicant/jobs', 'applicant\JobController@index');
$router->get('applicant/jobs/{id}', 'applicant\JobController@view');
$router->post('applicant/jobs/{id}/apply', 'applicant\JobController@apply');
$router->get('applicant/tests', 'applicant\TestController@index');
$router->get('applicant/tests/{id}', 'applicant\TestController@take');
$router->post('applicant/tests/{id}/submit', 'applicant\TestController@submit');
$router->get('applicant/tests/{id}/results', 'applicant\TestController@results');
$router->get('applicant/rankings', 'applicant\RankingController@index');

// ============= Recruitment Officer Routes =============
$router->get('officer/dashboard', 'officer\DashboardController@index');
$router->get('officer/profile', 'officer\ProfileController@index');
$router->post('officer/profile/update', 'officer\ProfileController@update');
$router->get('officer/jobs', 'officer\JobController@index');
$router->get('officer/jobs/create', 'officer\JobController@create');
$router->post('officer/jobs/store', 'officer\JobController@store');
$router->get('officer/jobs/{id}/edit', 'officer\JobController@edit');
$router->post('officer/jobs/{id}/update', 'officer\JobController@update');
$router->get('officer/applicants', 'officer\ApplicantController@index');
$router->get('officer/applicants/{id}', 'officer\ApplicantController@view');
$router->get('officer/cv-review', 'officer\CVController@index');
$router->get('officer/cv-review/{id}', 'officer\CVController@review');
$router->post('officer/cv-review/{id}/update-status', 'officer\CVController@updateStatus'); 
// ============= Test Management Routes =============
$router->get('officer/tests', 'officer\TestController@index');
$router->get('officer/tests/create', 'officer\TestController@create');
$router->post('officer/tests/store', 'officer\TestController@store');
$router->get('officer/tests/{id}', 'officer\TestController@view');
$router->get('officer/tests/{id}/edit', 'officer\TestController@edit');
$router->post('officer/tests/{id}/update', 'officer\TestController@update');
$router->get('officer/tests/{id}/delete', 'officer\TestController@delete');
$router->get('officer/rankings', 'officer\RankingController@index');
$router->get('officer/rankings/{id}/calculate', 'officer\RankingController@calculate');
$router->get('officer/shortlist', 'officer\ShortlistController@index');
$router->get('officer/shortlist/{id}/generate', 'officer\ShortlistController@generate');
$router->post('officer/shortlist/{id}/generate', 'officer\ShortlistController@generate');
$router->get('officer/shortlist/export', 'officer\ShortlistController@export');

// ============= Shortlist Management Routes =============
// $router->get('officer/shortlist/{jobId}/{userId}/toggle','officer\ShortlistController@toggleShortlist');
// $router->get('officer/shortlist/{jobId}/{userId}/add', 'officer\ShortlistController@manualShortlist');
// $router->get('officer/shortlist/{jobId}/{userId}/remove', 'officer\ShortlistController@removeShortlist');

// ============= Shortlist Management Routes =============
$router->get('officer/shortlist/toggle', 'officer\ShortlistController@toggleShortlist');
$router->get('officer/shortlist/manual', 'officer\ShortlistController@manualShortlist');
$router->get('officer/shortlist/remove', 'officer\ShortlistController@removeShortlist');

$router->dispatch($url);