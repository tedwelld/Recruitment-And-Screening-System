<?php
namespace app\controllers\officer;

use app\models\Job;
use app\models\Ranking;
use app\core\BaseController;

class ShortlistController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $rankingModel = new Ranking();

        $jobId = $_GET['job_id'] ?? null;
        $shortlist = [];
        $job = null;

        if ($jobId) {
            $job = $jobModel->getById($jobId);
            $shortlist = $rankingModel->getShortlist($jobId);
            
            // Debug: Check if rankings exist
            $rankings = $rankingModel->getRankings($jobId);
            $_SESSION['debug_rankings_count'] = count($rankings);
            $_SESSION['debug_job_id'] = $jobId;
        }

        // Get jobs created by this officer
        $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/shortlist', [
            'title' => 'Shortlisted Applicants - CVRanker',
            'shortlist' => $shortlist,
            'jobs' => $jobs,
            'selectedJob' => $job,
            'selectedJobId' => $jobId
        ]);
    }

    public function generate($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $topN = $_POST['top_n'] ?? 5;
        $rankingModel = new Ranking();
        
        // First, ensure rankings are calculated
        $rankings = $rankingModel->calculateRankings($id);
        
        // Then generate shortlist
        $shortlist = $rankingModel->generateShortlist($id, $topN);

        $_SESSION['success'] = "Shortlist generated successfully! Top {$topN} applicants have been shortlisted.";
        $this->redirect(BASE_URL . "/officer/shortlist?job_id={$id}");
    }

    // public function index() {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $jobModel = new Job();
    //     $rankingModel = new Ranking();

    //     $jobId = $_GET['job_id'] ?? null;
    //     $shortlist = [];
    //     $job = null;

    //     if ($jobId) {
    //         $job = $jobModel->getById($jobId);
    //         $shortlist = $rankingModel->getShortlist($jobId);
    //     }

    //     // Get jobs created by this officer
    //     $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

    //     $this->render('officer/shortlist', [
    //         'title' => 'Shortlisted Applicants - CVRanker',
    //         'shortlist' => $shortlist,
    //         'jobs' => $jobs,
    //         'selectedJob' => $job,
    //         'selectedJobId' => $jobId
    //     ]);
    // }

    // public function generate($id) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $topN = $_POST['top_n'] ?? 5;
    //     $rankingModel = new Ranking();
    //     $shortlist = $rankingModel->generateShortlist($id, $topN);

    //     $_SESSION['success'] = "Shortlist generated successfully! Top {$topN} applicants have been shortlisted.";
    //     $this->redirect(BASE_URL . "/officer/shortlist?job_id={$id}");
    // }

    public function export($jobId) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $format = $_GET['format'] ?? 'csv';
        $rankingModel = new Ranking();
        $shortlistData = $rankingModel->getShortlistForExport($jobId);

        if ($format === 'csv') {
            $this->exportCSV($shortlistData);
        } else {
            $this->exportPDF($shortlistData);
        }
    }

    private function exportCSV($data) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=shortlist_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        
        // Add CSV headers
        fputcsv($output, ['Rank', 'Name', 'Email', 'Phone', 'CV Score', 'Test Score', 'Total Score', 'CV File']);

        // Add data
        foreach ($data as $row) {
            fputcsv($output, [
                $row['rank_position'],
                $row['applicant_name'],
                $row['email'],
                $row['phone'],
                $row['cv_score'],
                $row['test_score'],
                $row['total_score'],
                $row['cv_file']
            ]);
        }

        fclose($output);
        exit;
    }

    private function exportPDF($data) {
        // Simple PDF generation - you might want to use a library like TCPDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename=shortlist_' . date('Y-m-d') . '.pdf');

        $html = "<h1>Shortlisted Applicants</h1>";
        $html .= "<table border='1' style='width:100%; border-collapse: collapse;'>";
        $html .= "<tr><th>Rank</th><th>Name</th><th>Email</th><th>Phone</th><th>CV Score</th><th>Test Score</th><th>Total Score</th></tr>";
        
        foreach ($data as $row) {
            $html .= "<tr>";
            $html .= "<td>{$row['rank_position']}</td>";
            $html .= "<td>{$row['applicant_name']}</td>";
            $html .= "<td>{$row['email']}</td>";
            $html .= "<td>{$row['phone']}</td>";
            $html .= "<td>{$row['cv_score']}</td>";
            $html .= "<td>{$row['test_score']}</td>";
            $html .= "<td>{$row['total_score']}</td>";
            $html .= "</tr>";
        }
        
        $html .= "</table>";

        // In a real implementation, you would use a PDF library
        echo $html;
        exit;
    }

    // public function toggleShortlist($jobId, $userId) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $rankingModel = new Ranking();
    //     if ($rankingModel->toggleShortlist($jobId, $userId)) {
    //         $_SESSION['success'] = "Shortlist status updated successfully!";
    //     } else {
    //         $_SESSION['error'] = "Failed to update shortlist status.";
    //     }

    //     $this->redirect("officer/rankings?job_id={$jobId}");
    // }

    // public function toggleShortlist($jobId, $userId) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $rankingModel = new Ranking();
    //     if ($rankingModel->toggleShortlist($jobId, $userId)) {
    //         $_SESSION['success'] = "Shortlist status updated successfully!";
    //     } else {
    //         $_SESSION['error'] = "Failed to update shortlist status.";
    //     }

    //     // Redirect back to rankings page
    //     $this->redirect(BASE_URL . "/officer/rankings?job_id={$jobId}");
    // }

    // public function manualShortlist($jobId, $userId) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $rankingModel = new Ranking();
    //     if ($rankingModel->manualShortlist($jobId, $userId)) {
    //         $_SESSION['success'] = "Applicant manually shortlisted!";
    //     } else {
    //         $_SESSION['error'] = "Failed to shortlist applicant.";
    //     }

    //     $this->redirect("officer/rankings?job_id={$jobId}");
    // }

    // public function removeShortlist($jobId, $userId) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $rankingModel = new Ranking();
    //     if ($rankingModel->removeFromShortlist($jobId, $userId)) {
    //         $_SESSION['success'] = "Applicant removed from shortlist!";
    //     } else {
    //         $_SESSION['error'] = "Failed to remove applicant from shortlist.";
    //     }

    //     $this->redirect("officer/rankings?job_id={$jobId}");
    // }

    public function toggleShortlist() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobId = $_GET['job_id'] ?? null;
        $userId = $_GET['user_id'] ?? null;

        if (!$jobId || !$userId) {
            $_SESSION['error'] = "Job ID and User ID are required.";
            $this->redirect('officer/rankings');
            return;
        }

        $rankingModel = new Ranking();
        if ($rankingModel->toggleShortlist($jobId, $userId)) {
            $_SESSION['success'] = "Shortlist status updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update shortlist status.";
        }

        $this->redirect(BASE_URL . "/officer/rankings?job_id={$jobId}");
    }

    public function manualShortlist() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobId = $_GET['job_id'] ?? null;
        $userId = $_GET['user_id'] ?? null;

        if (!$jobId || !$userId) {
            $_SESSION['error'] = "Job ID and User ID are required.";
            $this->redirect('officer/rankings');
            return;
        }

        $rankingModel = new Ranking();
        if ($rankingModel->manualShortlist($jobId, $userId)) {
            $_SESSION['success'] = "Applicant manually shortlisted!";
        } else {
            $_SESSION['error'] = "Failed to shortlist applicant.";
        }

        $this->redirect(BASE_URL . "/officer/rankings?job_id={$jobId}");
    }

    public function removeShortlist() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobId = $_GET['job_id'] ?? null;
        $userId = $_GET['user_id'] ?? null;

        if (!$jobId || !$userId) {
            $_SESSION['error'] = "Job ID and User ID are required.";
            $this->redirect('officer/rankings');
            return;
        }

        $rankingModel = new Ranking();
        if ($rankingModel->removeFromShortlist($jobId, $userId)) {
            $_SESSION['success'] = "Applicant removed from shortlist!";
        } else {
            $_SESSION['error'] = "Failed to remove applicant from shortlist.";
        }

        $this->redirect(BASE_URL . "/officer/rankings?job_id={$jobId}");
    }
}