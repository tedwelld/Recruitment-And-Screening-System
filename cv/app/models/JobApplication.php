<?php
namespace app\models;

use app\config\Database;

class JobApplication {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Apply for a job
     */
    public function create($jobId, $userId, $cvId = null) {
        // Check if already applied
        if ($this->hasApplied($jobId, $userId)) {
            return false;
        }

        $sql = "INSERT INTO job_applications (job_id, user_id, cv_id) 
                VALUES (:job_id, :user_id, :cv_id)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':cv_id', $cvId);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating job application: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user has already applied for a job
     */
    public function hasApplied($jobId, $userId) {
        $sql = "SELECT COUNT(*) FROM job_applications 
                WHERE job_id = :job_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Get applications by user
     */
    public function getByUser($userId) {
        $sql = "SELECT ja.*, j.title as job_title, j.description as job_description,
                       ja.applied_at, ja.status
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                WHERE ja.user_id = :user_id
                ORDER BY ja.applied_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get application count by user
     */
    public function getApplicationCount($userId) {
        $sql = "SELECT COUNT(*) FROM job_applications WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchColumn();
    }
}