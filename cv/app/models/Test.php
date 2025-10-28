<?php
namespace app\models;

use app\config\Database;

class Test {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new test
     */
    public function create($jobId, $title, $type, $description, $timeLimit, $passingScore, $createdBy) {
        $sql = "INSERT INTO tests (job_id, title, type, description, time_limit, passing_score, created_by) 
                VALUES (:job_id, :title, :type, :description, :time_limit, :passing_score, :created_by)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':time_limit', $timeLimit);
        $stmt->bindParam(':passing_score', $passingScore);
        $stmt->bindParam(':created_by', $createdBy);

        try {
            return $stmt->execute() ? $this->db->lastInsertId() : false;
        } catch (\PDOException $e) {
            error_log("Error creating test: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all tests with job information
     */
    public function getAll() {
        $sql = "SELECT t.*, j.title as job_title, u.name as created_by_name,
                       (SELECT COUNT(*) FROM questions q WHERE q.test_id = t.id) as question_count
                FROM tests t
                LEFT JOIN jobs j ON t.job_id = j.id
                LEFT JOIN users u ON t.created_by = u.id
                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get test by ID
     */
    public function getById($id) {
        $sql = "SELECT t.*, j.title as job_title, u.name as created_by_name
                FROM tests t
                LEFT JOIN jobs j ON t.job_id = j.id
                LEFT JOIN users u ON t.created_by = u.id
                WHERE t.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get tests by job ID
     */
    public function getByJob($jobId) {
        $sql = "SELECT t.*, 
                       (SELECT COUNT(*) FROM questions q WHERE q.test_id = t.id) as question_count
                FROM tests t
                WHERE t.job_id = :job_id AND t.is_active = TRUE
                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get tests created by specific officer
     */
    public function getByOfficer($officerId) {
        $sql = "SELECT t.*, j.title as job_title,
                       (SELECT COUNT(*) FROM questions q WHERE q.test_id = t.id) as question_count,
                       (SELECT COUNT(*) FROM test_attempts ta WHERE ta.test_id = t.id) as attempt_count
                FROM tests t
                LEFT JOIN jobs j ON t.job_id = j.id
                WHERE t.created_by = :officer_id
                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':officer_id', $officerId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Update test
     */
    public function update($id, $title, $type, $description, $timeLimit, $passingScore, $isActive) {
        $sql = "UPDATE tests SET 
                title = :title, 
                type = :type, 
                description = :description,
                time_limit = :time_limit,
                passing_score = :passing_score,
                is_active = :is_active,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':time_limit', $timeLimit);
        $stmt->bindParam(':passing_score', $passingScore);
        $stmt->bindParam(':is_active', $isActive);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete test
     */
    public function delete($id) {
        $sql = "DELETE FROM tests WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get test statistics
     */
    public function getTestStats($testId) {
        $sql = "SELECT 
                COUNT(DISTINCT ta.user_id) as total_attempts,
                AVG(ta.score) as average_score,
                MAX(ta.score) as highest_score,
                MIN(ta.score) as lowest_score,
                COUNT(CASE WHEN ta.score >= t.passing_score THEN 1 END) as passed_count
                FROM test_attempts ta
                JOIN tests t ON ta.test_id = t.id
                WHERE ta.test_id = :test_id AND ta.status = 'completed'";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':test_id', $testId);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}