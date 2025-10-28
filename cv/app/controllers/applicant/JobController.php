<?php
namespace app\controllers\applicant;

use app\models\CV;
use app\models\Job;
use app\core\BaseController;
use app\models\JobApplication;

class JobController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $jobs = $jobModel->getActiveJobs();

        // Check application status for each job
        $applicationModel = new JobApplication();
        foreach ($jobs as &$job) {
            $job['has_applied'] = $applicationModel->hasApplied($job['id'], $_SESSION['user']['id']);
        }

        $this->render('applicant/jobs/index', [
            'title' => 'Available Jobs - CVRanker',
            'jobs' => $jobs
        ]);
    }

    public function view($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $job = $jobModel->getJobWithApplicationStatus($id, $_SESSION['user']['id']);

        if (!$job) {
            $_SESSION['error'] = "Job not found or no longer available.";
            $this->redirect('applicant/jobs');
            return;
        }

        $cvModel = new CV();
        $userCVs = $cvModel->getByUser($_SESSION['user']['id']);

        $this->render('applicant/jobs/view', [
            'title' => $job['title'] . ' - CVRanker',
            'job' => $job,
            'userCVs' => $userCVs
        ]);
    }

    public function apply($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $cvId = $_POST['cv_id'] ?? null;

            // Validate if user has a valid CV
            $cvModel = new CV();
            if (!$cvId) {
                $_SESSION['error'] = "Please select a CV to apply with.";
                $this->redirect("applicant/jobs/{$id}");
                return;
            }

            // Verify CV belongs to user
            $cv = $cvModel->getById($cvId);
            if (!$cv || $cv['user_id'] != $userId) {
                $_SESSION['error'] = "Invalid CV selected.";
                $this->redirect("applicant/jobs/{$id}");
                return;
            }

            $applicationModel = new JobApplication();
            if ($applicationModel->create($id, $userId, $cvId)) {
                $_SESSION['success'] = "Application submitted successfully!";
                $this->redirect(BASE_URL . '/applicant/jobs');
            } else {
                $_SESSION['error'] = "Failed to submit application. You may have already applied for this job.";
                $this->redirect(BASE_URL . "/applicant/jobs/{$id}");
            }
        }
    }
}