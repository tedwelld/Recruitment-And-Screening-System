<?php
namespace app\controllers\officer;

use app\models\Job;
use app\models\User;
use app\core\BaseController;

class DashboardController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $userModel = new User();
        $jobModel = new Job();

        // Get dashboard statistics
        $stats = $userModel->getDashboardStats();
        
        // Get recent jobs created by this officer
        $recentJobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/dashboard', [
            'title' => 'Officer Dashboard - CVRanker',
            'stats' => $stats,
            'recentJobs' => $recentJobs
        ]);
    }
}