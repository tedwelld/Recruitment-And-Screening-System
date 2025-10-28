<?php
namespace app\models;

use app\config\Database;

class TestAttempt {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new test attempt
     */
    public function create($userId, $testId, $jobId) {
        $sql = "INSERT INTO test_attempts (user_id, test_id, job_id, status) 
                VALUES (:user_id, :test_id, :job_id, 'in_progress')";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':test_id', $testId);
        $stmt->bindParam(':job_id', $jobId);

        try {
            return $stmt->execute() ? $this->db->lastInsertId() : false;
        } catch (\PDOException $e) {
            error_log("Error creating test attempt: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get test attempt by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM test_attempts WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get user's attempt for a specific test
     */
    public function getUserAttempt($userId, $testId, $jobId) {
        $sql = "SELECT * FROM test_attempts 
                WHERE user_id = :user_id AND test_id = :test_id AND job_id = :job_id
                ORDER BY started_at DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':test_id', $testId);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Update test attempt score and status
     */
    public function updateScore($attemptId, $score, $status = 'completed') {
        $sql = "UPDATE test_attempts SET 
                score = :score, 
                status = :status,
                completed_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $attemptId);
        
        return $stmt->execute();
    }

    /**
     * Get user's completed test attempts
     */
    public function getUserCompletedAttempts($userId) {
        $sql = "SELECT ta.*, t.title as test_title, t.type as test_type, j.title as job_title
                FROM test_attempts ta
                JOIN tests t ON ta.test_id = t.id
                JOIN jobs j ON ta.job_id = j.id
                WHERE ta.user_id = :user_id AND ta.status = 'completed'
                ORDER BY ta.completed_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}