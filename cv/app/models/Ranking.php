<?php
namespace app\models;

use app\config\Database;

class Ranking {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // /**
    //  * Calculate rankings for a job
    //  */
    // public function calculateRankings($jobId) {
    //     // Get all applications for this job with scores
    //     $sql = "SELECT ja.*, u.name as applicant_name, u.email,
    //                    c.score as cv_score, 
    //                    (SELECT SUM(score) FROM test_scores WHERE user_id = ja.user_id AND job_id = ja.job_id) as test_score
    //             FROM job_applications ja
    //             JOIN users u ON ja.user_id = u.id
    //             LEFT JOIN cvs c ON ja.cv_id = c.id
    //             WHERE ja.job_id = :job_id
    //             ORDER BY (COALESCE(c.score, 0) + COALESCE((SELECT SUM(score) FROM test_scores WHERE user_id = ja.user_id AND job_id = ja.job_id), 0)) DESC";
        
    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':job_id', $jobId);
    //     $stmt->execute();
    //     $applications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
    //     // Update scores and rankings
    //     $rank = 1;
    //     foreach ($applications as $application) {
    //         $totalScore = $application['cv_score'] + $application['test_score'];
            
    //         // Update application scores
    //         $this->updateApplicationScores($application['id'], $application['cv_score'], $application['test_score'], $totalScore);
            
    //         // Update ranking
    //         $this->updateRanking($jobId, $application['user_id'], $totalScore, $rank);
    //         $rank++;
    //     }
        
    //     return $applications;
    // }

    /**
     * Update application scores
     */
    private function updateApplicationScores($applicationId, $cvScore, $testScore, $totalScore) {
        $sql = "UPDATE job_applications 
                SET cv_score = :cv_score, test_score = :test_score, total_score = :total_score 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':cv_score', $cvScore);
        $stmt->bindParam(':test_score', $testScore);
        $stmt->bindParam(':total_score', $totalScore);
        $stmt->bindParam(':id', $applicationId);
        
        return $stmt->execute();
    }

    /**
     * Update ranking entry
     */
    private function updateRanking($jobId, $userId, $totalScore, $rank) {
        // Check if ranking exists
        $checkSql = "SELECT id FROM rankings WHERE job_id = :job_id AND user_id = :user_id";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->bindParam(':job_id', $jobId);
        $checkStmt->bindParam(':user_id', $userId);
        $checkStmt->execute();
        
        if ($checkStmt->fetch()) {
            // Update existing ranking
            $sql = "UPDATE rankings SET total_score = :total_score, rank_position = :rank 
                    WHERE job_id = :job_id AND user_id = :user_id";
        } else {
            // Insert new ranking
            $sql = "INSERT INTO rankings (job_id, user_id, total_score, rank_position) 
                    VALUES (:job_id, :user_id, :total_score, :rank)";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':total_score', $totalScore);
        $stmt->bindParam(':rank', $rank);
        
        return $stmt->execute();
    }

    /**
     * Get rankings for a job
     */
    public function getRankings($jobId) {
        $sql = "SELECT r.*, u.name as applicant_name, u.email, u.phone,
                       ja.cv_score, ja.test_score, ja.total_score,
                       c.file_name as cv_file
                FROM rankings r
                JOIN users u ON r.user_id = u.id
                JOIN job_applications ja ON ja.job_id = r.job_id AND ja.user_id = r.user_id
                LEFT JOIN cvs c ON ja.cv_id = c.id
                WHERE r.job_id = :job_id
                ORDER BY r.rank_position ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Generate shortlist
     */
    public function generateShortlist($jobId, $topN = 5) {
        // Clear existing shortlist
        $clearSql = "UPDATE rankings SET shortlisted = FALSE WHERE job_id = :job_id";
        $clearStmt = $this->db->prepare($clearSql);
        $clearStmt->bindParam(':job_id', $jobId);
        $clearStmt->execute();
        
        // Set top N applicants as shortlisted
        $shortlistSql = "UPDATE rankings SET shortlisted = TRUE 
                         WHERE job_id = :job_id AND rank_position <= :top_n";
        $shortlistStmt = $this->db->prepare($shortlistSql);
        $shortlistStmt->bindParam(':job_id', $jobId);
        $shortlistStmt->bindParam(':top_n', $topN);
        $shortlistStmt->execute();
        
        return $this->getShortlist($jobId);
    }

    // /**
    //  * Get shortlisted applicants
    //  */
    // public function getShortlist($jobId) {
    //     $sql = "SELECT r.*, u.name as applicant_name, u.email, u.phone,
    //                    ja.cv_score, ja.test_score, ja.total_score,
    //                    c.file_name as cv_file, j.title as job_title
    //             FROM rankings r
    //             JOIN users u ON r.user_id = u.id
    //             JOIN job_applications ja ON ja.job_id = r.job_id AND ja.user_id = r.user_id
    //             LEFT JOIN cvs c ON ja.cv_id = c.id
    //             JOIN jobs j ON r.job_id = j.id
    //             WHERE r.job_id = :job_id AND r.shortlisted = TRUE
    //             ORDER BY r.rank_position ASC";
        
    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':job_id', $jobId);
    //     $stmt->execute();
        
    //     return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    // }

    /**
     * Get shortlist data for export
     */
    public function getShortlistForExport($jobId) {
        $sql = "SELECT u.name as applicant_name, u.email, u.phone,
                       r.total_score, r.rank_position,
                       ja.cv_score, ja.test_score,
                       c.file_name as cv_file, j.title as job_title
                FROM rankings r
                JOIN users u ON r.user_id = u.id
                JOIN job_applications ja ON ja.job_id = r.job_id AND ja.user_id = r.user_id
                LEFT JOIN cvs c ON ja.cv_id = c.id
                JOIN jobs j ON r.job_id = j.id
                WHERE r.job_id = :job_id AND r.shortlisted = TRUE
                ORDER BY r.rank_position ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Toggle shortlist status for an applicant
     */
    public function toggleShortlist($jobId, $userId) {
        $sql = "UPDATE rankings SET shortlisted = NOT shortlisted 
                WHERE job_id = :job_id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        
        return $stmt->execute();
    }

    /**
     * Manually shortlist an applicant
     */
    public function manualShortlist($jobId, $userId) {
        // First ensure the ranking exists
        $checkSql = "SELECT id FROM rankings WHERE job_id = :job_id AND user_id = :user_id";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->bindParam(':job_id', $jobId);
        $checkStmt->bindParam(':user_id', $userId);
        $checkStmt->execute();
        
        if (!$checkStmt->fetch()) {
            // Create ranking entry if it doesn't exist
            $createSql = "INSERT INTO rankings (job_id, user_id, total_score, rank_position, shortlisted) 
                        VALUES (:job_id, :user_id, 0, 999, TRUE)";
            $createStmt = $this->db->prepare($createSql);
            $createStmt->bindParam(':job_id', $jobId);
            $createStmt->bindParam(':user_id', $userId);
            return $createStmt->execute();
        } else {
            // Update existing entry
            $updateSql = "UPDATE rankings SET shortlisted = TRUE 
                        WHERE job_id = :job_id AND user_id = :user_id";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->bindParam(':job_id', $jobId);
            $updateStmt->bindParam(':user_id', $userId);
            return $updateStmt->execute();
        }
    }

    /**
     * Remove from shortlist
     */
    public function removeFromShortlist($jobId, $userId) {
        $sql = "UPDATE rankings SET shortlisted = FALSE 
                WHERE job_id = :job_id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        
        return $stmt->execute();
    }

    /**
     * Get shortlist status for an applicant
     */
    public function getShortlistStatus($jobId, $userId) {
        $sql = "SELECT shortlisted FROM rankings 
                WHERE job_id = :job_id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ? (bool)$result['shortlisted'] : false;
    }

    // /**
    //  * Improved ranking calculation with job-specific CV scoring
    //  */
    // public function calculateRankings($jobId) {
    //     // Get job requirements
    //     $jobSql = "SELECT required_skills, requirements FROM jobs WHERE id = :job_id";
    //     $jobStmt = $this->db->prepare($jobSql);
    //     $jobStmt->bindParam(':job_id', $jobId);
    //     $jobStmt->execute();
    //     $job = $jobStmt->fetch(\PDO::FETCH_ASSOC);
        
    //     // Get all applications for this job
    //     $sql = "SELECT ja.*, u.name as applicant_name, u.email,
    //                    c.id as cv_id, c.score as base_cv_score
    //             FROM job_applications ja
    //             JOIN users u ON ja.user_id = u.id
    //             LEFT JOIN cvs c ON ja.cv_id = c.id
    //             WHERE ja.job_id = :job_id";
        
    //     $stmt = $this->db->prepare($sql);
    //     $stmt->bindParam(':job_id', $jobId);
    //     $stmt->execute();
    //     $applications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
    //     $cvModel = new CV();
    //     $rankings = [];
        
    //     foreach ($applications as $application) {
    //         $cvScore = 0;
    //         $testScore = 0;
            
    //         // Calculate job-specific CV score
    //         if ($application['cv_id']) {
    //             $cvScore = $cvModel->scoreCVAgainstJob(
    //                 $application['cv_id'], 
    //                 $job['required_skills'] . ' ' . $job['requirements']
    //             );
    //         }
            
    //         // Get test score
    //         $testSql = "SELECT SUM(score) as total_test_score 
    //                    FROM test_scores 
    //                    WHERE user_id = :user_id AND job_id = :job_id";
    //         $testStmt = $this->db->prepare($testSql);
    //         $testStmt->bindParam(':user_id', $application['user_id']);
    //         $testStmt->bindParam(':job_id', $jobId);
    //         $testStmt->execute();
    //         $testResult = $testStmt->fetch(\PDO::FETCH_ASSOC);
    //         $testScore = $testResult['total_test_score'] ?? 0;
            
    //         $totalScore = $cvScore + $testScore;
            
    //         $rankings[] = [
    //             'application' => $application,
    //             'cv_score' => $cvScore,
    //             'test_score' => $testScore,
    //             'total_score' => $totalScore
    //         ];
    //     }
        
    //     // Sort by total score
    //     usort($rankings, function($a, $b) {
    //         return $b['total_score'] - $a['total_score'];
    //     });
        
    //     // Update database with rankings
    //     $rank = 1;
    //     foreach ($rankings as $ranking) {
    //         $this->updateApplicationScores(
    //             $ranking['application']['id'], 
    //             $ranking['cv_score'], 
    //             $ranking['test_score'], 
    //             $ranking['total_score']
    //         );
            
    //         $this->updateRanking(
    //             $jobId, 
    //             $ranking['application']['user_id'], 
    //             $ranking['total_score'], 
    //             $rank
    //         );
    //         $rank++;
    //     }
        
    //     return $rankings;
    // }

    /**
     * Calculate rankings for a job
     */
    public function calculateRankings($jobId) {
        // First, let's update CV scores if they haven't been calculated
        $this->updateMissingCVScores($jobId);
        
        // Get all applications for this job with scores
        $sql = "SELECT ja.*, u.name as applicant_name, u.email,
                    c.score as cv_score, 
                    (SELECT SUM(score) FROM test_scores WHERE user_id = ja.user_id AND job_id = ja.job_id) as test_score
                FROM job_applications ja
                JOIN users u ON ja.user_id = u.id
                LEFT JOIN cvs c ON ja.cv_id = c.id
                WHERE ja.job_id = :job_id
                ORDER BY (COALESCE(c.score, 0) + COALESCE((SELECT SUM(score) FROM test_scores WHERE user_id = ja.user_id AND job_id = ja.job_id), 0)) DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        $applications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Update scores and rankings
        $rank = 1;
        foreach ($applications as $application) {
            $cvScore = $application['cv_score'] ?? 0;
            $testScore = $application['test_score'] ?? 0;
            $totalScore = $cvScore + $testScore;
            
            // Update application scores
            $this->updateApplicationScores($application['id'], $cvScore, $testScore, $totalScore);
            
            // Update ranking
            $this->updateRanking($jobId, $application['user_id'], $totalScore, $rank);
            $rank++;
        }
        
        return $applications;
    }

    /**
     * Update CV scores for applications that don't have scores yet
     */
    private function updateMissingCVScores($jobId) {
        // Get applications with CVs that don't have scores
        $sql = "SELECT ja.id as application_id, c.id as cv_id, c.user_id
                FROM job_applications ja
                JOIN cvs c ON ja.cv_id = c.id
                WHERE ja.job_id = :job_id AND (c.score IS NULL OR c.score = 0)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        $applicationsWithoutScores = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Update scores for these CVs
        $cvModel = new CV();
        foreach ($applicationsWithoutScores as $app) {
            // Parse CV and generate score if not already parsed
            $sections = $cvModel->getCVSections($app['cv_id']);
            if (empty($sections)) {
                $cv = $cvModel->getById($app['cv_id']);
                if ($cv) {
                    $sections = $cvModel->parseCV($app['cv_id'], $cv['file_path']);
                }
            }
            
            // If we have sections, calculate total score
            if (!empty($sections)) {
                $totalScore = array_sum(array_column($sections, 'score'));
                $cvModel->updateCVScore($app['cv_id'], $totalScore);
            }
        }
    }

    /**
     * Get shortlisted applicants
     */
    public function getShortlist($jobId) {
        $sql = "SELECT r.*, u.name as applicant_name, u.email, u.phone,
                    ja.cv_score, ja.test_score, ja.total_score, ja.cv_id,
                    c.file_name as cv_file, j.title as job_title
                FROM rankings r
                JOIN users u ON r.user_id = u.id
                JOIN job_applications ja ON ja.job_id = r.job_id AND ja.user_id = r.user_id
                LEFT JOIN cvs c ON ja.cv_id = c.id
                JOIN jobs j ON r.job_id = j.id
                WHERE r.job_id = :job_id AND r.shortlisted = TRUE
                ORDER BY r.rank_position ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}