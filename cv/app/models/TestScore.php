<?php
namespace app\models;

use app\config\Database;

class TestScore {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new test score record
     */
    public function create($userId, $testId, $jobId, $score, $maxScore = 100) {
        $sql = "INSERT INTO test_scores (user_id, test_id, job_id, score, max_score) 
                VALUES (:user_id, :test_id, :job_id, :score, :max_score)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':test_id', $testId);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':max_score', $maxScore);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating test score: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get test scores by user and job
     */
    public function getByUserAndJob($userId, $jobId) {
        $sql = "SELECT ts.*, t.title as test_title, t.type as test_type
                FROM test_scores ts
                JOIN tests t ON ts.test_id = t.id
                WHERE ts.user_id = :user_id AND ts.job_id = :job_id
                ORDER BY ts.completed_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}