<?php
namespace app\controllers\applicant;

use app\models\Test;
use app\models\Question;
use app\models\Answer;
use app\models\TestAttempt;
use app\models\ApplicantResponse;
use app\models\JobApplication;
use app\core\BaseController;

class TestController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user']['id'];
        $testModel = new Test();
        $applicationModel = new JobApplication();
        $attemptModel = new TestAttempt();

        // Get jobs the applicant has applied to
        $applications = $applicationModel->getByUser($userId);
        
        $availableTests = [];
        $completedTests = [];
        
        foreach ($applications as $application) {
            // Get tests for this job
            $tests = $testModel->getByJob($application['job_id']);
            
            foreach ($tests as $test) {
                // Check if applicant has already attempted this test
                $attempt = $attemptModel->getUserAttempt($userId, $test['id'], $application['job_id']);
                
                $testData = [
                    'test' => $test,
                    'job_title' => $application['job_title'],
                    'job_id' => $application['job_id'],
                    'application_status' => $application['status']
                ];
                
                if ($attempt && $attempt['status'] === 'completed') {
                    $testData['attempt'] = $attempt;
                    $completedTests[] = $testData;
                } else {
                    $testData['attempt'] = $attempt;
                    $availableTests[] = $testData;
                }
            }
        }

        $this->render('applicant/tests/index', [
            'title' => 'My Tests - CVRanker',
            'availableTests' => $availableTests,
            'completedTests' => $completedTests
        ]);
    }

    public function take($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user']['id'];
        $testModel = new Test();
        $questionModel = new Question();
        $attemptModel = new TestAttempt();

        // Get test details
        $test = $testModel->getById($id);
        if (!$test) {
            $_SESSION['error'] = "Test not found.";
            $this->redirect('applicant/tests');
            return;
        }

        // Check if user has applied for the job
        $applicationModel = new JobApplication();
        $hasApplied = $applicationModel->hasApplied($test['job_id'], $userId);
        if (!$hasApplied) {
            $_SESSION['error'] = "You need to apply for the job before taking this test.";
            $this->redirect('applicant/tests');
            return;
        }

        // Check for existing attempt
        $existingAttempt = $attemptModel->getUserAttempt($userId, $id, $test['job_id']);
        
        if ($existingAttempt) {
            if ($existingAttempt['status'] === 'completed') {
                $_SESSION['error'] = "You have already completed this test.";
                $this->redirect('applicant/tests');
                return;
            } elseif ($existingAttempt['status'] === 'in_progress') {
                // Continue existing attempt
                $attempt = $existingAttempt;
            }
        } else {
            // Create new attempt
            $attemptId = $attemptModel->create($userId, $id, $test['job_id']);
            if (!$attemptId) {
                $_SESSION['error'] = "Failed to start test. Please try again.";
                $this->redirect('applicant/tests');
                return;
            }
            $attempt = $attemptModel->getById($attemptId);
        }

        // Get test questions with answers
        $questions = $questionModel->getByTest($id);
        $questionsWithAnswers = [];
        
        foreach ($questions as $question) {
            $questionsWithAnswers[] = $questionModel->getWithAnswers($question['id']);
        }

        // Get existing responses
        $responseModel = new ApplicantResponse();
        $existingResponses = [];
        $responses = $responseModel->getByAttempt($attempt['id']);
        foreach ($responses as $response) {
            $existingResponses[$response['question_id']] = $response['answer_id'];
        }

        $this->render('applicant/tests/take', [
            'title' => 'Take Test - ' . $test['title'],
            'test' => $test,
            'questions' => $questionsWithAnswers,
            'attempt' => $attempt,
            'existingResponses' => $existingResponses,
            'timeRemaining' => $this->calculateTimeRemaining($attempt, $test)
        ]);
    }

    public function submit($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = "Invalid request method.";
            $this->redirect('applicant/tests');
            return;
        }

        $userId = $_SESSION['user']['id'];
        $testModel = new Test();
        $questionModel = new Question();
        $attemptModel = new TestAttempt();
        $responseModel = new ApplicantResponse();

        // Get test and attempt
        $test = $testModel->getById($id);
        $attempt = $attemptModel->getUserAttempt($userId, $id, $test['job_id']);

        if (!$attempt || $attempt['status'] === 'completed') {
            $_SESSION['error'] = "Invalid test attempt.";
            $this->redirect('applicant/tests');
            return;
        }

        // Calculate score - IMPROVED SCORING SYSTEM
        $totalScore = 0;
        $maxPossibleScore = 0;
        $correctAnswers = 0;
        $totalQuestions = 0;
        
        $questions = $questionModel->getByTest($id);

        foreach ($questions as $question) {
            $totalQuestions++;
            $maxPossibleScore += $question['weight'];
            
            $answerId = $_POST['question_' . $question['id']] ?? null;
            if ($answerId) {
                // Get answer score
                $answerModel = new Answer();
                $answers = $answerModel->getByQuestion($question['id']);
                
                foreach ($answers as $answer) {
                    if ($answer['id'] == $answerId) {
                        $totalScore += $answer['score'];
                        if ($answer['score'] > 0) {
                            $correctAnswers++;
                        }
                        
                        // Save response
                        $responseModel->create(
                            $userId,
                            $question['id'],
                            $answerId,
                            $answer['score']
                        );
                        break;
                    }
                }
            }
        }

        // Calculate percentage score
        $percentageScore = $maxPossibleScore > 0 ? round(($totalScore / $maxPossibleScore) * 100) : 0;
        
        // Determine if passed based on passing score percentage
        $passed = $percentageScore >= $test['passing_score'];

        // Update attempt with score and mark as completed
        $attemptModel->updateScore($attempt['id'], $percentageScore, 'completed');

        // Save test score for ranking
        $testScoreModel = new \app\models\TestScore();
        $testScoreModel->create(
            $userId,
            $id,
            $test['job_id'],
            $percentageScore, // Store percentage for ranking
            $maxPossibleScore
        );

        $_SESSION['success'] = "Test submitted successfully! Score: {$correctAnswers}/{$totalQuestions} correct answers ({$percentageScore}%) - " . ($passed ? "PASSED" : "FAILED");
        $this->redirect('applicant/tests');
    }

    public function results($id) {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user']['id'];
        $testModel = new Test();
        $attemptModel = new TestAttempt();
        $responseModel = new ApplicantResponse();
        $questionModel = new Question();

        // Get test details
        $test = $testModel->getById($id);
        if (!$test) {
            $_SESSION['error'] = "Test not found.";
            $this->redirect('applicant/tests');
            return;
        }

        // Get attempt
        $attempt = $attemptModel->getUserAttempt($userId, $id, $test['job_id']);
        if (!$attempt || $attempt['status'] !== 'completed') {
            $_SESSION['error'] = "No completed test attempt found.";
            $this->redirect('applicant/tests');
            return;
        }

        // Get questions with correct answers and user responses
        $questions = $questionModel->getByTest($id);
        $detailedQuestions = [];
        $totalQuestions = 0;
        $correctAnswers = 0;
        $maxPossibleScore = 0;
        $userScore = 0;
        
        foreach ($questions as $question) {
            $totalQuestions++;
            $maxPossibleScore += $question['weight'];
            
            $questionWithAnswers = $questionModel->getWithAnswers($question['id']);
            $userResponse = $responseModel->getUserResponse($attempt['id'], $question['id']);
            
            $isCorrect = false;
            if ($userResponse) {
                $userScore += $userResponse['score'];
                $isCorrect = $userResponse['score'] > 0;
                if ($isCorrect) {
                    $correctAnswers++;
                }
            }
            
            $detailedQuestions[] = [
                'question' => $questionWithAnswers,
                'user_response' => $userResponse,
                'is_correct' => $isCorrect
            ];
        }

        // Calculate percentage
        $percentageScore = $maxPossibleScore > 0 ? round(($userScore / $maxPossibleScore) * 100) : 0;

        $this->render('applicant/tests/results', [
            'title' => 'Test Results - ' . $test['title'],
            'test' => $test,
            'attempt' => $attempt,
            'questions' => $detailedQuestions,
            'passing_score' => $test['passing_score'],
            'correct_answers' => $correctAnswers,
            'total_questions' => $totalQuestions,
            'percentage_score' => $percentageScore,
            'user_score' => $userScore,
            'max_possible_score' => $maxPossibleScore
        ]);
    }

    private function calculateTimeRemaining($attempt, $test) {
        if (!$test['time_limit']) {
            return null; // No time limit
        }

        $startTime = strtotime($attempt['started_at']);
        $endTime = $startTime + ($test['time_limit'] * 60); // Convert to seconds
        $currentTime = time();
        
        $remaining = $endTime - $currentTime;
        return max(0, $remaining); // Return 0 if time is up
    }

    private function isAnswerCorrect($userResponse, $questionWithAnswers) {
        foreach ($questionWithAnswers['answers'] as $answer) {
            if ($answer['id'] == $userResponse['answer_id'] && $answer['score'] > 0) {
                return true;
            }
        }
        return false;
    }
}