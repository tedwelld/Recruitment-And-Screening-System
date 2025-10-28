<?php
namespace app\controllers\applicant;

use app\models\Ranking;
use app\models\JobApplication;
use app\core\BaseController;

class RankingController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user']['id'];
        $rankingModel = new Ranking();
        $applicationModel = new JobApplication();

        // Get all jobs the applicant has applied to
        $applications = $applicationModel->getByUser($userId);
        
        $rankingsData = [];
        
        foreach ($applications as $application) {
            $jobRankings = $rankingModel->getRankings($application['job_id']);
            
            // Find applicant's ranking in this job
            $applicantRanking = null;
            $totalApplicants = count($jobRankings);
            
            foreach ($jobRankings as $ranking) {
                if ($ranking['user_id'] == $userId) {
                    $applicantRanking = $ranking;
                    break;
                }
            }
            
            if ($applicantRanking) {
                $rankingsData[] = [
                    'job_title' => $application['job_title'],
                    'job_id' => $application['job_id'],
                    'rank_position' => $applicantRanking['rank_position'],
                    'total_applicants' => $totalApplicants,
                    'cv_score' => $applicantRanking['cv_score'],
                    'test_score' => $applicantRanking['test_score'],
                    'total_score' => $applicantRanking['total_score'],
                    'shortlisted' => $applicantRanking['shortlisted'],
                    'applied_at' => $application['applied_at']
                ];
            }
        }

        $this->render('applicant/rankings/index', [
            'title' => 'My Rankings - CVRanker',
            'rankings' => $rankingsData
        ]);
    }
}