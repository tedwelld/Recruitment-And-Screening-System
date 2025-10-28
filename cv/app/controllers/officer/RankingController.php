<?php
namespace app\controllers\officer;

use app\models\Job;
use app\models\Ranking;
use app\core\BaseController;

class RankingController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $rankingModel = new Ranking();

        $jobId = $_GET['job_id'] ?? null;
        $rankings = [];
        $job = null;

        if ($jobId) {
            $job = $jobModel->getById($jobId);
            $rankings = $rankingModel->getRankings($jobId);
        }

        // Get jobs created by this officer
        $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/rankings', [
            'title' => 'Applicant Rankings - CVRanker',
            'rankings' => $rankings,
            'jobs' => $jobs,
            'selectedJob' => $job,
            'selectedJobId' => $jobId
        ]);
    }

    public function calculate($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $rankingModel = new Ranking();
        $rankings = $rankingModel->calculateRankings($id);

        $_SESSION['success'] = "Rankings calculated successfully!";
        $this->redirect("officer/rankings?job_id={$id}");
    }
}