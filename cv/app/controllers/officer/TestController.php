<?php
namespace app\controllers\officer;

use app\models\Job;
use app\models\Test;
use app\models\Answer;
use app\models\Question;
use app\core\BaseController;

class TestController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $testModel = new Test();
        $tests = $testModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/tests/index', [
            'title' => 'Test Management - CVRanker',
            'tests' => $tests
        ]);
    }

    public function create() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $jobModel = new Job();
        $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/tests/create', [
            'title' => 'Create Test - CVRanker',
            'jobs' => $jobs
        ]);
    }

    public function store() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $jobId = $_POST['job_id'] ?? '';
            $title = $_POST['title'] ?? '';
            $type = $_POST['type'] ?? 'aptitude';
            $description = $_POST['description'] ?? '';
            $timeLimit = $_POST['time_limit'] ?? 0;
            $passingScore = $_POST['passing_score'] ?? 60;
            $questions = $_POST['questions'] ?? [];

            // Validate required fields
            if (empty($jobId) || empty($title)) {
                $_SESSION['error'] = "Job and title are required fields.";
                $this->redirect('officer/tests/create');
                return;
            }

            $testModel = new Test();
            $testId = $testModel->create($jobId, $title, $type, $description, $timeLimit, $passingScore, $_SESSION['user']['id']);

            if ($testId) {
                // Save questions and answers
                $questionModel = new Question();
                $answerModel = new Answer();

                foreach ($questions as $questionData) {
                    $questionText = $questionData['text'] ?? '';
                    $questionType = $questionData['type'] ?? 'multiple_choice';
                    $weight = $questionData['weight'] ?? 1;
                    $answers = $questionData['answers'] ?? [];

                    if (!empty($questionText)) {
                        $questionId = $questionModel->create($testId, $questionText, $questionType, $weight);

                        if ($questionId && !empty($answers)) {
                            foreach ($answers as $answerData) {
                                $answerText = $answerData['text'] ?? '';
                                $score = $answerData['score'] ?? 0;

                                if (!empty($answerText)) {
                                    $answerModel->create($questionId, $answerText, $score);
                                }
                            }
                        }
                    }
                }

                $_SESSION['success'] = "Test created successfully!";
                $this->redirect('officer/tests');
            } else {
                $_SESSION['error'] = "Failed to create test. Please try again.";
                $this->redirect('officer/tests/create');
            }
        }
    }

    public function view($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $testModel = new Test();
        $questionModel = new Question();
        $answerModel = new Answer();

        $test = $testModel->getById($id);
        
        if (!$test) {
            $_SESSION['error'] = "Test not found.";
            $this->redirect('officer/tests');
            return;
        }

        // Verify test belongs to this officer
        if ($test['created_by'] != $_SESSION['user']['id']) {
            $_SESSION['error'] = "You don't have permission to view this test.";
            $this->redirect('officer/tests');
            return;
        }

        $questions = $questionModel->getByTest($id);
        
        // Get answers for each question
        foreach ($questions as &$question) {
            $question['answers'] = $answerModel->getByQuestion($question['id']);
        }

        // Get test statistics
        $stats = $testModel->getTestStats($id);

        $this->render('officer/tests/view', [
            'title' => $test['title'] . ' - CVRanker',
            'test' => $test,
            'questions' => $questions,
            'stats' => $stats
        ]);
    }

    public function edit($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $testModel = new Test();
        $questionModel = new Question();
        $jobModel = new Job();

        $test = $testModel->getById($id);
        
        if (!$test) {
            $_SESSION['error'] = "Test not found.";
            $this->redirect('officer/tests');
            return;
        }

        // Verify test belongs to this officer
        if ($test['created_by'] != $_SESSION['user']['id']) {
            $_SESSION['error'] = "You don't have permission to edit this test.";
            $this->redirect('officer/tests');
            return;
        }

        $questions = $questionModel->getByTest($id);
        
        // Get answers for each question
        foreach ($questions as &$question) {
            $question['answers'] = $answerModel->getByQuestion($question['id']);
        }

        $jobs = $jobModel->getByOfficer($_SESSION['user']['id']);

        $this->render('officer/tests/edit', [
            'title' => 'Edit Test - ' . $test['title'],
            'test' => $test,
            'questions' => $questions,
            'jobs' => $jobs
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
            $type = $_POST['type'] ?? 'aptitude';
            $description = $_POST['description'] ?? '';
            $timeLimit = $_POST['time_limit'] ?? 0;
            $passingScore = $_POST['passing_score'] ?? 60;
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            // Validate required fields
            if (empty($title)) {
                $_SESSION['error'] = "Title is required.";
                $this->redirect("officer/tests/{$id}/edit");
                return;
            }

            $testModel = new Test();
            if ($testModel->update($id, $title, $type, $description, $timeLimit, $passingScore, $isActive)) {
                $_SESSION['success'] = "Test updated successfully!";
                $this->redirect('officer/tests');
            } else {
                $_SESSION['error'] = "Failed to update test. Please try again.";
                $this->redirect("officer/tests/{$id}/edit");
            }
        }
    }

    public function delete($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
            $this->redirect('login');
            return;
        }

        $testModel = new Test();
        $test = $testModel->getById($id);

        if (!$test) {
            $_SESSION['error'] = "Test not found.";
            $this->redirect('officer/tests');
            return;
        }

        // Verify test belongs to this officer
        if ($test['created_by'] != $_SESSION['user']['id']) {
            $_SESSION['error'] = "You don't have permission to delete this test.";
            $this->redirect('officer/tests');
            return;
        }

        if ($testModel->delete($id)) {
            $_SESSION['success'] = "Test deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete test. Please try again.";
        }

        $this->redirect('officer/tests');
    }
}