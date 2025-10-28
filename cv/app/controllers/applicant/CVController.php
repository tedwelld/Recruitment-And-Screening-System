<?php
namespace app\controllers\applicant;

use app\models\CV;
use app\core\BaseController;

class CVController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $cvModel = new CV();
        $cvs = $cvModel->getByUser($_SESSION['user']['id']);

        $this->render('applicant/cv/index', [
            'title' => 'My CVs - CVRanker',
            'cvs' => $cvs
        ]);
    }

    public function upload() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            
            // Handle file upload
            $uploadResult = $this->handleCVUpload();
            
            if ($uploadResult['success']) {
                $cvModel = new CV();
                $cvId = $cvModel->create(
                    $userId,
                    $uploadResult['file_path'],
                    $uploadResult['file_name'],
                    $uploadResult['file_size'],
                    $uploadResult['file_type']
                );

                if ($cvId) {
                    // Simulate CV validation (you'll implement actual validation later)
                    $validationResult = $this->validateCVStructure($uploadResult['file_path']);
                    $cvModel->updateStatus($cvId, $validationResult['status'], $validationResult['notes']);

                    $_SESSION['success'] = "CV uploaded successfully! " . $validationResult['message'];
                } else {
                    $_SESSION['error'] = "Failed to save CV information to database.";
                }
            } else {
                $_SESSION['error'] = $uploadResult['error'];
            }

            $this->redirect(BASE_URL . '/applicant/cv');
        }
    }

    private function handleCVUpload() {
        if (!isset($_FILES['cv_file']) || $_FILES['cv_file']['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Please select a file to upload.'];
        }

        $file = $_FILES['cv_file'];
        $uploadDir = 'public/uploads/cvs/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Validate file type
        $allowed_types = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $allowed_extensions = ['pdf', 'docx'];
        
        $file_type = $file['type'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_type, $allowed_types) || !in_array($file_extension, $allowed_extensions)) {
            return ['success' => false, 'error' => 'Only PDF and DOCX files are allowed.'];
        }
        
        // Validate file size (max 5MB)
        if ($file['size'] > 5242880) {
            return ['success' => false, 'error' => 'File size must be less than 5MB.'];
        }
        
        // Generate unique filename
        $new_filename = uniqid('cv_', true) . '.' . $file_extension;
        $targetPath = $uploadDir . $new_filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [
                'success' => true,
                'file_path' => $targetPath,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'file_type' => $file_type
            ];
        } else {
            return ['success' => false, 'error' => 'Failed to upload file. Please try again.'];
        }
    }

    private function validateCVStructure($filePath) {
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        // Extract text based on file type
        $extractedText = $this->extractTextFromFile($filePath, $fileExtension);
        
        if (!$extractedText) {
            return [
                'status' => 'invalid',
                'message' => 'Could not extract text from CV file.',
                'notes' => 'File may be corrupted or in an unsupported format.'
            ];
        }

        // Parse and validate CV structure
        $parsedData = $this->parseCVContent($extractedText);
        
        return $this->validateParsedCV($parsedData);
    }

    private function extractTextFromFile($filePath, $fileExtension) {
        switch ($fileExtension) {
            case 'docx':
                return $this->extractTextFromDocx($filePath);
            case 'pdf':
                return $this->extractTextFromPdf($filePath);
            default:
                return null;
        }
    }

    private function extractTextFromDocx($filePath) {
        try {
            $zip = new \ZipArchive();
            if ($zip->open($filePath) === TRUE) {
                // Look for the main document XML
                if (($index = $zip->locateName("word/document.xml")) !== FALSE) {
                    $content = $zip->getFromIndex($index);
                    $zip->close();
                    
                    // Remove XML tags and clean up text
                    $content = preg_replace('/<[^>]+>/', ' ', $content);
                    $content = preg_replace('/\s+/', ' ', $content);
                    $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
                    
                    return trim($content);
                }
                $zip->close();
            }
        } catch (\Exception $e) {
            error_log("DOCX extraction error: " . $e->getMessage());
        }
        return null;
    }

    private function extractTextFromPdf($filePath) {
        // For PDF parsing, you might want to use a library like Smalot\PdfParser
        // For now, we'll use shell command with pdftotext if available
        if (function_exists('shell_exec') && is_file($filePath)) {
            $text = shell_exec('pdftotext -layout "' . $filePath . '" - 2>/dev/null');
            if ($text) {
                return trim($text);
            }
        }
        
        // Fallback: try to read as text (works for some PDFs)
        $content = file_get_contents($filePath);
        if (preg_match('/\/FlateDecode/', $content)) {
            // This is a compressed PDF, we can't parse it easily without a library
            return null;
        }
        
        // Simple text extraction
        $content = preg_replace('/[^\x20-\x7E\x0A\x0D]/', '', $content);
        return trim($content);
    }

    private function parseCVContent($content) {
        $content = strtolower($content);
        
        $parsedData = [
            'sections' => [],
            'has_personal_info' => false,
            'has_education' => false,
            'has_work_experience' => false,
            'has_skills' => false,
            'missing_sections' => [],
            'validation_notes' => []
        ];

        // Define required sections and their variations
        $requiredSections = [
            'personal_info' => [
                'patterns' => ['personal information', 'personal info', 'contact information', 'contact details'],
                'found' => false
            ],
            'education' => [
                'patterns' => ['education', 'qualification', 'academic background', 'educational background'],
                'found' => false
            ],
            'work_experience' => [
                'patterns' => ['work experience', 'employment history', 'professional experience', 'work history'],
                'found' => false
            ],
            'skills' => [
                'patterns' => ['skills', 'technical skills', 'competencies', 'abilities'],
                'found' => false
            ]
        ];

        // Check for each required section
        foreach ($requiredSections as $sectionKey => $sectionData) {
            foreach ($sectionData['patterns'] as $pattern) {
                if (strpos($content, strtolower($pattern)) !== false) {
                    $requiredSections[$sectionKey]['found'] = true;
                    $parsedData['sections'][] = ucfirst($pattern);
                    break;
                }
            }
            
            if (!$requiredSections[$sectionKey]['found']) {
                $parsedData['missing_sections'][] = ucfirst(str_replace('_', ' ', $sectionKey));
            }
        }

        // Set individual flags
        $parsedData['has_personal_info'] = $requiredSections['personal_info']['found'];
        $parsedData['has_education'] = $requiredSections['education']['found'];
        $parsedData['has_work_experience'] = $requiredSections['work_experience']['found'];
        $parsedData['has_skills'] = $requiredSections['skills']['found'];

        // Extract specific information for scoring
        $this->extractDetailedInfo($parsedData, $content);

        return $parsedData;
    }

    private function extractDetailedInfo(&$parsedData, $content) {
        // Extract email
        if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $content, $emailMatches)) {
            $parsedData['validation_notes'][] = "Email found: " . $emailMatches[0];
        }

        // Extract phone number
        if (preg_match('/\+?[0-9][0-9\s\-\(\)]{7,}/', $content, $phoneMatches)) {
            $parsedData['validation_notes'][] = "Phone number found";
        }

        // Check for education keywords
        $educationKeywords = ['degree', 'university', 'college', 'institution', 'qualification', 'diploma', 'certificate'];
        $educationCount = 0;
        foreach ($educationKeywords as $keyword) {
            if (stripos($content, $keyword) !== false) {
                $educationCount++;
            }
        }
        if ($educationCount > 0) {
            $parsedData['validation_notes'][] = "Education details detected";
        }

        // Check for experience keywords
        $experienceKeywords = ['experience', 'years', 'worked', 'employed', 'job', 'position', 'responsibilities'];
        $experienceCount = 0;
        foreach ($experienceKeywords as $keyword) {
            if (stripos($content, $keyword) !== false) {
                $experienceCount++;
            }
        }
        if ($experienceCount > 0) {
            $parsedData['validation_notes'][] = "Work experience details detected";
        }

        // Check for skills keywords
        $skillsKeywords = ['php', 'java', 'python', 'javascript', 'mysql', 'html', 'css', 'c++', 'node', 'react'];
        $skillsFound = [];
        foreach ($skillsKeywords as $skill) {
            if (stripos($content, $skill) !== false) {
                $skillsFound[] = $skill;
            }
        }
        if (!empty($skillsFound)) {
            $parsedData['validation_notes'][] = "Skills detected: " . implode(', ', $skillsFound);
        }
    }

    private function validateParsedCV($parsedData) {
        $missingSections = $parsedData['missing_sections'];
        
        if (empty($missingSections)) {
            return [
                'status' => 'valid',
                'message' => 'CV structure meets all requirements.',
                'notes' => 'All required sections found. ' . 
                          ($parsedData['validation_notes'] ? 
                           'Additional details: ' . implode('; ', $parsedData['validation_notes']) : 
                           'CV format is acceptable.')
            ];
        } else {
            return [
                'status' => 'invalid',
                'message' => 'CV is missing required sections.',
                'notes' => 'Missing required sections: ' . implode(', ', $missingSections) . 
                          '. Please ensure your CV includes Personal Information, Education, Work Experience, and Skills sections.'
            ];
        }
    }

    // private function validateCVStructure($filePath) {
    //     // This is a simplified validation - you'll implement actual CV parsing later
    //     // For now, we'll simulate validation
        
    //     $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
    //     // Simulate validation process
    //     $randomStatus = ['valid', 'invalid'][rand(0, 1)];
        
    //     if ($randomStatus === 'valid') {
    //         return [
    //             'status' => 'valid',
    //             'message' => 'Your CV has been validated successfully.',
    //             'notes' => 'CV structure meets requirements.'
    //         ];
    //     } else {
    //         return [
    //             'status' => 'invalid',
    //             'message' => 'Your CV failed validation. Please ensure it includes all required sections.',
    //             'notes' => 'Missing required sections: Education, Work Experience, Skills'
    //         ];
    //     }
    // }
}