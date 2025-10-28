<?php
namespace app\models;

use app\config\Database;

class ApplicantResponse {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new response
     */
    public function create($userId, $questionId, $answerId, $score) {
        $sql = "INSERT INTO applicant_responses (user_id, question_id, answer_id, score) 
                VALUES (:user_id, :question_id, :answer_id, :score)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':question_id', $questionId);
        $stmt->bindParam(':answer_id', $answerId);
        $stmt->bindParam(':score', $score);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating applicant response: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get responses by attempt
     */
    public function getByAttempt($attemptId) {
        $sql = "SELECT ar.*, q.question_text, a.answer_text
                FROM applicant_responses ar
                JOIN questions q ON ar.question_id = q.id
                JOIN answers a ON ar.answer_id = a.id
                JOIN test_attempts ta ON ar.user_id = ta.user_id
                WHERE ta.id = :attempt_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':attempt_id', $attemptId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get user response for a specific question in an attempt
     */
    public function getUserResponse($attemptId, $questionId) {
        $sql = "SELECT ar.*, a.answer_text, a.score
                FROM applicant_responses ar
                JOIN answers a ON ar.answer_id = a.id
                JOIN test_attempts ta ON ar.user_id = ta.user_id
                WHERE ta.id = :attempt_id AND ar.question_id = :question_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':attempt_id', $attemptId);
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}