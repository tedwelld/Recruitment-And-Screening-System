<?php
namespace app\controllers\officer;

use app\models\Job;
use app\core\BaseController;

class JobController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/jobs/index', [
            'title' => 'Job Management - CVRanker',
            'jobs' => $jobs
        ]);
    }

    public function create() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $this->render('officer/jobs/create', [
            'title' => 'Create Job - CVRanker'
        ]);
    }

    public function store() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $requirements = $_POST['requirements'] ?? '';
            $minEducation = $_POST['min_education'] ?? '';
            $minExperience = $_POST['min_experience'] ?? '';
            $requiredSkills = $_POST['required_skills'] ?? '';

            // Validate required fields
            if (empty($title) || empty($description) || empty($requirements)) {
                $_SESSION['error'] = "Title, description, and requirements are required fields.";
                $this->redirect('officer/jobs/create');
                return;
            }

            $jobModel = new Job();
            if ($jobModel->create($title, $description, $requirements, $minEducation, $minExperience, $requiredSkills, $_SESSION['user']['id'])) {
                $_SESSION['success'] = "Job posting created successfully!";
                $this->redirect('officer/jobs');
            } else {
                $_SESSION['error'] = "Failed to create job posting. Please try again.";
                $this->redirect('officer/jobs/create');
            }
        }
    }

    public function edit($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $job = $jobModel->getById($id);

        // Check if job exists and belongs to this officer
        if (!$job || $job['created_by'] != $_SESSION['user']['id']) {
            $_SESSION['error'] = "Job not found or access denied.";
            $this->redirect('officer/jobs');
            return;
        }

        $this->render('officer/jobs/edit', [
            'title' => 'Edit Job - CVRanker',
            'job' => $job
        ]);
    }

    public function update($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $requirements = $_POST['requirements'] ?? '';
            $minEducation = $_POST['min_education'] ?? '';
            $minExperience = $_POST['min_experience'] ?? '';
            $requiredSkills = $_POST['required_skills'] ?? '';

            // Validate required fields
            if (empty($title) || empty($description) || empty($requirements)) {
                $_SESSION['error'] = "Title, description, and requirements are required fields.";
                $this->redirect("officer/jobs/{$id}/edit");
                return;
            }

            $jobModel = new Job();
            if ($jobModel->update($id, $title, $description, $requirements, $minEducation, $minExperience, $requiredSkills)) {
                $_SESSION['success'] = "Job posting updated successfully!";
                $this->redirect('officer/jobs');
            } else {
                $_SESSION['error'] = "Failed to update job posting. Please try again.";
                $this->redirect("officer/jobs/{$id}/edit");
            }
        }
    }
}