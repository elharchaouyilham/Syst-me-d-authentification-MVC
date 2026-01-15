<?php
session_start();

require_once __DIR__ . '/../models/User.php';

class AuthController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role_id = $_POST['role_id'] ?? 3;

            if (empty($email) || empty($password)) {
                $error = "Tous les champs sont obligatoires.";
                include __DIR__ . '/../views/auth/register.php';
                return;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            if ($this->userModel->create($email, $hashedPassword, $role_id)) {
                $_SESSION['success'] = "Inscription réussie ! Connectez-vous.";
                header('Location: index.php?action=login');
                exit;
            } else {
                $error = "Erreur lors de l'inscription.";
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;

                switch($user['role']) {
                    case 'admin':
                        header('Location: ../views/admin/dashboard.php');
                        break;
                    case 'company':
                        header('Location: ../views/company/dashboard.php');
                        break;
                    case 'candidate':
                        header('Location: ../views/candidate/dashboard.php');
                        break;
                    default:
                        header('Location: index.php?action=login');
                        break;
                }
                exit;
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
