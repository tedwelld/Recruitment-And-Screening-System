<?php
namespace app\controllers\officer;

use app\models\CV;
use app\models\Job;
use app\core\BaseController;

class CVController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $cvModel = new CV();
        $status = $_GET['status'] ?? null;
        
        $cvs = $cvModel->getCVsForReview($status);

        $this->render('officer/cv_review', [
            'title' => 'CV Review - CVRanker',
            'cvs' => $cvs,
            'currentStatus' => $status
        ]);
    }

    // public function review($id) {
    //     // Check authentication and role
    //     if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    //         $this->redirect('login');
    //         return;
    //     }

    //     $cvModel = new CV();
    //     $cv = $cvModel->getCVWithDetails($id);

    //     if (!$cv) {
    //         $_SESSION['error'] = "CV not found.";
    //         $this->redirect('officer/cv-review');
    //         return;
    //     }

    //     // Parse CV if not already parsed
    //     $sections = $cvModel->getCVSections($id);
    //     if (empty($sections)) {
    //         $sections = $cvModel->parseCV($id, $cv['file_path']);
    //     }

    //     $this->render('officer/cv_detail', [
    //         'title' => 'CV Review - ' . $cv['applicant_name'],
    //         'cv' => $cv,
    //         'sections' => $sections
    //     ]);
    // }

    
    public function review($id) {
    // Check authentication and role
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
        $this->redirect('login');
        return;
    }

    $cvModel = new CV();
    
    // Ensure CV has score column and score
    $cvModel->ensureCVHasScore($id);
    
    $cv = $cvModel->getCVWithDetails($id);

    if (!$cv) {
        $_SESSION['error'] = "CV not found.";
        $this->redirect('officer/cv-review');
        return;
    }

    // Parse CV if not already parsed
    $sections = $cvModel->getCVSections($id);
    if (empty($sections)) {
        $sections = $cvModel->parseCV($id, $cv['file_path']);
    }

    $this->render('officer/cv_detail', [
        'title' => 'CV Review - ' . $cv['applicant_name'],
        'cv' => $cv,
        'sections' => $sections
    ]);
}

    public function updateStatus($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'] ?? '';
            $notes = $_POST['validation_notes'] ?? '';

            $cvModel = new CV();
            if ($cvModel->updateStatus($id, $status, $notes)) {
                $_SESSION['success'] = "CV status updated successfully!";
            } else {
                $_SESSION['error'] = "Failed to update CV status.";
            }

            $this->redirect("officer/cv-review/{$id}");
        }
    }
}