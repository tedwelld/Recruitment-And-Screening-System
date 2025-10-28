<?php
namespace app\controllers;

use app\models\User;
use app\core\BaseController;

class AuthController extends BaseController {

    public function redirectToLogin()
    {
        $this->redirect(BASE_URL . '/login');
    }

    public function register()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get form data
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $role = $_POST['role'] ?? 'applicant';
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $phone = $_POST['phone'] ?? '';

            // Validate required fields
            if (empty($name) || empty($email) || empty($password) || empty($firstName) || empty($lastName)) {
                $error = "All fields are required";
            } 
            // Validate passwords match
            else if ($password !== $confirm_password) {
                $error = "Passwords do not match";
            } 
            // Validate password strength
            else if (strlen($password) < 6) {
                $error = "Password must be at least 6 characters long";
            } else {
                // Check if email already exists
                $userModel = new User();
                if ($userModel->emailExists($email)) {
                    $error = "Email already registered";
                } else {
                    // Handle file upload
                    $profilePic = $this->handleProfilePicUpload();

                    // Create new user
                    if ($userModel->create($name, $email, $password, $role, $firstName, $lastName, $phone, $profilePic)) {
                        $success = "Registration successful! You can now login.";
                        // Redirect to login after successful registration
                        $_SESSION['success'] = $success;
                        $this->redirect('login');
                        return;
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }

        $this->render('auth/register', [
            'error' => $error,
            'success' => $success,
            'title' => 'Register - CVRanker'
        ]);
    }

    public function login()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Set user session
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'profile_pic' => $user['profile_pic']
                ];

                // Redirect based on role
                switch ($user['role']) {
                    case 'officer':
                        $this->redirect('officer/dashboard');
                        break;
                    case 'admin':
                        $this->redirect('admin/dashboard');
                        break;
                    default:
                        $this->redirect('applicant/dashboard');
                }
                return;
            } else {
                $error = "Invalid email or password";
            }
        }

        // Check for success message from registration
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['success']);

        $this->render('auth/login', [
            'error' => $error,
            'success' => $success,
            'title' => 'Login - CVRanker'
        ]);
    }

    public function logout()
    {
        // Unset all session variables
        $_SESSION = [];

        // Destroy the session
        session_destroy();

        // Redirect to login page
        $this->redirect('login');
    }

    private function handleProfilePicUpload()
    {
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
            $error = $file['error'];
            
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
            $new_filename = uniqid('profile_', true) . '.' . $extension;
            $targetPath = $uploadDir . $new_filename;
            
            // Move uploaded file
            if (move_uploaded_file($tmp_path, $targetPath)) {
                return $targetPath; // Return the path to store in database
            }
        }
        return null;
    }
}