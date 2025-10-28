<?php
namespace app\controllers\applicant;

use app\models\CV;
use app\models\Job;
use app\core\BaseController;
use app\models\JobApplication;

class DashboardController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $applicationModel = new JobApplication();
        $cvModel = new CV();
        $jobModel = new Job();

        $userId = $_SESSION['user']['id'];

        // Get dashboard statistics
        $stats = [
            'total_applications' => $applicationModel->getApplicationCount($userId),
            'pending_applications' => 0, // You can implement this based on status
            'cv_uploaded' => count($cvModel->getByUser($userId)) > 0,
            'latest_cv_status' => $this->getLatestCVStatus($cvModel, $userId)
        ];

        // Get recent applications
        $recentApplications = $applicationModel->getByUser($userId);

        $this->render('applicant/dashboard', [
            'title' => 'Applicant Dashboard - CVRanker',
            'stats' => $stats,
            'recentApplications' => array_slice($recentApplications, 0, 5) // Last 5 applications
        ]);
    }

    private function getLatestCVStatus($cvModel, $userId) {
        $cvs = $cvModel->getByUser($userId);
        if (empty($cvs)) {
            return 'no_cv';
        }
        return $cvs[0]['status']; // Return status of most recent CV
    }
}