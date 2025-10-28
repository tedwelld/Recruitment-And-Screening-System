<?php
namespace app\controllers\applicant;

use app\models\User;
use app\core\BaseController;

class ProfileController extends BaseController {

    public function index() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user']['id']);

        $this->render('applicant/profile/index', [
            'title' => 'My Profile - CVRanker',
            'user' => $user
        ]);
    }

    public function update() {
        // Check authentication and role
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
            $this->redirect('login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $userModel = new User();
            $user = $userModel->findById($userId);

            // Validate required fields
            if (empty($firstName) || empty($lastName) || empty($email)) {
                $_SESSION['error'] = "First name, last name, and email are required fields.";
                $this->redirect('applicant/profile');
                return;
            }

            // Check if email already exists (excluding current user)
            $existingUser = $userModel->findByEmail($email);
            if ($existingUser && $existingUser['id'] != $userId) {
                $_SESSION['error'] = "Email already exists. Please use a different email.";
                $this->redirect('applicant/profile');
                return;
            }

            // Handle profile picture upload
            $profilePic = $this->handleProfilePicUpload();
            
            // Handle password change if provided
            $passwordUpdated = false;
            if (!empty($currentPassword) && !empty($newPassword)) {
                if (!password_verify($currentPassword, $user['password'])) {
                    $_SESSION['error'] = "Current password is incorrect.";
                    $this->redirect('applicant/profile');
                    return;
                }

                if ($newPassword !== $confirmPassword) {
                    $_SESSION['error'] = "New passwords do not match.";
                    $this->redirect('applicant/profile');
                    return;
                }

                if (strlen($newPassword) < 6) {
                    $_SESSION['error'] = "New password must be at least 6 characters long.";
                    $this->redirect('applicant/profile');
                    return;
                }

                // Update password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $this->updatePassword($userId, $hashedPassword);
                $passwordUpdated = true;
            }

            // Update profile
            if ($userModel->updateProfile($userId, $firstName, $lastName, $email, $phone, $profilePic)) {
                // Update session data
                $_SESSION['user']['first_name'] = $firstName;
                $_SESSION['user']['last_name'] = $lastName;
                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['phone'] = $phone;
                if ($profilePic) {
                    $_SESSION['user']['profile_pic'] = $profilePic;
                }

                $successMessage = "Profile updated successfully!";
                if ($passwordUpdated) {
                    $successMessage .= " Password has been updated.";
                }
                $_SESSION['success'] = $successMessage;
            } else {
                $_SESSION['error'] = "Failed to update profile. Please try again.";
            }

            $this->redirect('applicant/profile');
        }
    }

    private function updatePassword($userId, $hashedPassword) {
        $database = new \app\config\Database();
        $db = $database->getConnection();

        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $userId);
        
        return $stmt->execute();
    }

    private function handleProfilePicUpload() {
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'public/uploads/profile_pics/';
            
            // Create directory if not exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Get file info
            $file = $_FILES['profile_pic'];
            $filename = basename($file['name']);
            $tmp_path = $file['tmp_name'];
            $size = $file['size'];
            
            // Validate file type
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmp_path);
            
            if (!in_array($mime, $allowed_types)) {
                return null; // Invalid file type
            }
            
            // Validate file size (max 2MB)
            if ($size > 2097152) {
                return null; // File too large
            }
            
            // Generate unique filename
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $new_filename = 'profile_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $new_filename;
            
            // Move uploaded file
            if (move_uploaded_file($tmp_path, $targetPath)) {
                return $targetPath; // Return the path to store in database
            }
        }
        return null;
    }
}