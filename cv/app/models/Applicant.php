<?php
namespace app\models;

use app\config\Database;

class Applicant {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all applicants with their statistics
     */
    public function getAllApplicants() {
        $sql = "SELECT u.id, u.name, u.email, u.phone, u.created_at, u.profile_pic,
                       COUNT(ja.id) as total_applications,
                       COUNT(CASE WHEN ja.status = 'shortlisted' THEN 1 END) as shortlisted_applications,
                       COUNT(DISTINCT c.id) as cv_count,
                       MAX(c.uploaded_at) as latest_cv_upload
                FROM users u
                LEFT JOIN job_applications ja ON u.id = ja.user_id
                LEFT JOIN cvs c ON u.id = c.user_id
                WHERE u.role = 'applicant'
                GROUP BY u.id
                ORDER BY u.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get applicant details by ID
     */
    public function getApplicantById($id) {
        $sql = "SELECT u.*, 
                       COUNT(ja.id) as total_applications,
                       COUNT(CASE WHEN ja.status = 'shortlisted' THEN 1 END) as shortlisted_applications,
                       COUNT(DISTINCT c.id) as cv_count
                FROM users u
                LEFT JOIN job_applications ja ON u.id = ja.user_id
                LEFT JOIN cvs c ON u.id = c.user_id
                WHERE u.id = :id AND u.role = 'applicant'
                GROUP BY u.id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get applicant's job applications
     */
    public function getApplicantApplications($userId) {
        $sql = "SELECT ja.*, j.title as job_title, j.description as job_description,
                       ja.status, ja.applied_at, ja.cv_score, ja.test_score, ja.total_score,
                       r.rank_position, r.shortlisted
                FROM job_applications ja
                JOIN jobs j ON ja.job_id = j.id
                LEFT JOIN rankings r ON r.job_id = ja.job_id AND r.user_id = ja.user_id
                WHERE ja.user_id = :user_id
                ORDER BY ja.applied_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get applicant's CVs
     */
    public function getApplicantCVs($userId) {
        $sql = "SELECT * FROM cvs 
                WHERE user_id = :user_id 
                ORDER BY uploaded_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get applicant's test results
     */
    public function getApplicantTestResults($userId) {
        $sql = "SELECT ts.*, t.title as test_title, t.type as test_type, j.title as job_title
                FROM test_scores ts
                JOIN tests t ON ts.test_id = t.id
                JOIN jobs j ON ts.job_id = j.id
                WHERE ts.user_id = :user_id
                ORDER BY ts.completed_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Search applicants by name or email
     */
    public function searchApplicants($searchTerm) {
        $sql = "SELECT u.id, u.name, u.email, u.phone, u.created_at,
                       COUNT(ja.id) as total_applications,
                       COUNT(DISTINCT c.id) as cv_count
                FROM users u
                LEFT JOIN job_applications ja ON u.id = ja.user_id
                LEFT JOIN cvs c ON u.id = c.user_id
                WHERE u.role = 'applicant' 
                AND (u.name LIKE :search OR u.email LIKE :search)
                GROUP BY u.id
                ORDER BY u.name";

        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$searchTerm%";
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}