<?php
namespace app\controllers\officer;

use app\models\CV;
use app\models\Applicant;
use app\core\BaseController;

class ApplicantController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $applicantModel = new Applicant();
        
        $search = $_GET['search'] ?? '';
        if ($search) {
            $applicants = $applicantModel->searchApplicants($search);
        } else {
            $applicants = $applicantModel->getAllApplicants();
        }

        $this->render('officer/applicants/index', [
            'title' => 'Manage Applicants - CVRanker',
            'applicants' => $applicants,
            'searchTerm' => $search
        ]);
    }

    public function view($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $applicantModel = new Applicant();
        $applicant = $applicantModel->getApplicantById($id);

        if (!$applicant) {
            $_SESSION['error'] = "Applicant not found.";
            $this->redirect('officer/applicants');
            return;
        }

        $applications = $applicantModel->getApplicantApplications($id);
        $cvs = $applicantModel->getApplicantCVs($id);
        $testResults = $applicantModel->getApplicantTestResults($id);

        $this->render('officer/applicants/view', [
            'title' => 'Applicant Details - ' . $applicant['name'],
            'applicant' => $applicant,
            'applications' => $applications,
            'cvs' => $cvs,
            'testResults' => $testResults
        ]);
    }
}