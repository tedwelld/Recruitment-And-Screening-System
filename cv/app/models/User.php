<?php
namespace app\models;

use app\config\Database;

class User {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new user
     */
    public function create($name, $email, $password, $role, $firstName, $lastName, $phone = null, $profilePic = null) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role, first_name, last_name, phone, profile_pic) 
                VALUES (:name, :email, :password, :role, :first_name, :last_name, :phone, :profile_pic)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':profile_pic', $profilePic);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating user: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Find user by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $firstName, $lastName, $email, $phone, $profilePic = null) {
        $query = "UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone";
        
        if ($profilePic) {
            $query .= ", profile_pic = :profile_pic";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(":first_name", $firstName);
        $stmt->bindParam(":last_name", $lastName);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":id", $id);
        
        if ($profilePic) {
            $stmt->bindParam(":profile_pic", $profilePic);
        }
        
        return $stmt->execute();
    }

    /**
     * Get all applicants
     */
    public function getApplicants() {
        $sql = "SELECT * FROM users WHERE role = 'applicant' ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all recruitment officers
     */
    public function getOfficers() {
        $sql = "SELECT * FROM users WHERE role = 'officer' ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get statistics for officer dashboard
     */
    public function getDashboardStats() {
        $stats = [];
        
        // Total applicants
        $sql = "SELECT COUNT(*) as total_applicants FROM users WHERE role = 'applicant'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['total_applicants'] = $stmt->fetchColumn();
        
        // Total jobs
        $sql = "SELECT COUNT(*) as total_jobs FROM jobs";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['total_jobs'] = $stmt->fetchColumn();
        
        // Pending CV reviews
        $sql = "SELECT COUNT(*) as pending_cvs FROM cvs WHERE status = 'pending'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['pending_cvs'] = $stmt->fetchColumn();
        
        return $stats;
    }
}