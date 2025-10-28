<?php
namespace app\models;

use app\config\Database;

class Job {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new job posting
     */
    public function create($title, $description, $requirements, $minEducation, $minExperience, $requiredSkills, $createdBy) {
        $sql = "INSERT INTO jobs (title, description, requirements, min_education, min_experience, required_skills, created_by) 
                VALUES (:title, :description, :requirements, :min_education, :min_experience, :required_skills, :created_by)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':requirements', $requirements);
        $stmt->bindParam(':min_education', $minEducation);
        $stmt->bindParam(':min_experience', $minExperience);
        $stmt->bindParam(':required_skills', $requiredSkills);
        $stmt->bindParam(':created_by', $createdBy);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating job: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all jobs
     */
    public function getAll() {
        $sql = "SELECT j.*, u.name as created_by_name 
                FROM jobs j 
                LEFT JOIN users u ON j.created_by = u.id 
                ORDER BY j.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get job by ID
     */
    public function getById($id) {
        $sql = "SELECT j.*, u.name as created_by_name 
                FROM jobs j 
                LEFT JOIN users u ON j.created_by = u.id 
                WHERE j.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Update job posting
     */
    public function update($id, $title, $description, $requirements, $minEducation, $minExperience, $requiredSkills) {
        $sql = "UPDATE jobs SET 
                title = :title, 
                description = :description, 
                requirements = :requirements,
                min_education = :min_education,
                min_experience = :min_experience,
                required_skills = :required_skills,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':requirements', $requirements);
        $stmt->bindParam(':min_education', $minEducation);
        $stmt->bindParam(':min_experience', $minExperience);
        $stmt->bindParam(':required_skills', $requiredSkills);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete job posting
     */
    public function delete($id) {
        $sql = "DELETE FROM jobs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get jobs created by specific officer
     */
    public function getByOfficer($officerId) {
        $sql = "SELECT * FROM jobs WHERE created_by = :officer_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':officer_id', $officerId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get active jobs
     */
    public function getActiveJobs() {
        $sql = "SELECT j.*, u.name as created_by_name 
                FROM jobs j 
                LEFT JOIN users u ON j.created_by = u.id 
                WHERE j.status = 'active'
                ORDER BY j.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get job with application status for user
     */
    public function getJobWithApplicationStatus($jobId, $userId) {
        $sql = "SELECT j.*, 
                    (SELECT COUNT(*) FROM job_applications ja 
                        WHERE ja.job_id = j.id AND ja.user_id = :user_id) as has_applied
                FROM jobs j 
                WHERE j.id = :job_id AND j.status = 'active'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':job_id', $jobId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}