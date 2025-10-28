<?php
namespace app\models;

use app\config\Database;

class Question {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new question
     */
    public function create($testId, $questionText, $questionType, $weight, $isRequired = true) {
        $sql = "INSERT INTO questions (test_id, question_text, question_type, weight, is_required) 
                VALUES (:test_id, :question_text, :question_type, :weight, :is_required)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':test_id', $testId);
        $stmt->bindParam(':question_text', $questionText);
        $stmt->bindParam(':question_type', $questionType);
        $stmt->bindParam(':weight', $weight);
        $stmt->bindParam(':is_required', $isRequired);

        try {
            return $stmt->execute() ? $this->db->lastInsertId() : false;
        } catch (\PDOException $e) {
            error_log("Error creating question: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get questions by test ID
     */
    public function getByTest($testId) {
        $sql = "SELECT q.*, 
                       (SELECT COUNT(*) FROM answers a WHERE a.question_id = q.id) as answer_count
                FROM questions q
                WHERE q.test_id = :test_id
                ORDER BY q.id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':test_id', $testId);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get question with answers
     */
    public function getWithAnswers($questionId) {
        $sql = "SELECT q.*, a.id as answer_id, a.answer_text, a.score
                FROM questions q
                LEFT JOIN answers a ON q.id = a.question_id
                WHERE q.id = :question_id
                ORDER BY a.id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':question_id', $questionId);
        $stmt->execute();
        
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        if (empty($result)) {
            return null;
        }

        // Format the result
        $question = [
            'id' => $result[0]['id'],
            'test_id' => $result[0]['test_id'],
            'question_text' => $result[0]['question_text'],
            'question_type' => $result[0]['question_type'],
            'weight' => $result[0]['weight'],
            'is_required' => $result[0]['is_required'],
            'answers' => []
        ];

        foreach ($result as $row) {
            if ($row['answer_id']) {
                $question['answers'][] = [
                    'id' => $row['answer_id'],
                    'answer_text' => $row['answer_text'],
                    'score' => $row['score']
                ];
            }
        }

        return $question;
    }

    /**
     * Update question
     */
    public function update($id, $questionText, $questionType, $weight, $isRequired) {
        $sql = "UPDATE questions SET 
                question_text = :question_text,
                question_type = :question_type,
                weight = :weight,
                is_required = :is_required
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':question_text', $questionText);
        $stmt->bindParam(':question_type', $questionType);
        $stmt->bindParam(':weight', $weight);
        $stmt->bindParam(':is_required', $isRequired);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete question
     */
    public function delete($id) {
        $sql = "DELETE FROM questions WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Delete all questions for a test
     */
    public function deleteByTest($testId) {
        $sql = "DELETE FROM questions WHERE test_id = :test_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':test_id', $testId);
        
        return $stmt->execute();
    }
}