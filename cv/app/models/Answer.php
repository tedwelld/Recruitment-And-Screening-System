<?php
namespace app\models;

use app\config\Database;

class Answer {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new answer
     */
    public function create($questionId, $answerText, $score) {
        $sql = "INSERT INTO answers (question_id, answer_text, score) 
                VALUES (:question_id, :answer_text, :score)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':question_id', $questionId);
        $stmt->bindParam(':answer_text', $answerText);
        $stmt->bindParam(':score', $score);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating answer: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get answers by question ID
     */
    public function getByQuestion($questionId) {
        $sql = "SELECT * FROM answers WHERE question_id = :question_id ORDER BY id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Update answer
     */
    public function update($id, $answerText, $score) {
        $sql = "UPDATE answers SET 
                answer_text = :answer_text,
                score = :score
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':answer_text', $answerText);
        $stmt->bindParam(':score', $score);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete answer
     */
    public function delete($id) {
        $sql = "DELETE FROM answers WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Delete all answers for a question
     */
    public function deleteByQuestion($questionId) {
        $sql = "DELETE FROM answers WHERE question_id = :question_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':question_id', $questionId);
        
        return $stmt->execute();
    }
}