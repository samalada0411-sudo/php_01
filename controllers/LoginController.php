<?php
require_once "../framework/BaseJujutsuController.php";

//пароль и логин admin

class LoginController extends BaseJujutsuController {
    public $template = "login.twig";
    public $title = "Авторизация";

    public function get(array $context) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['is_logged']) && $_SESSION['is_logged'] === true) {
            header("Location: /");
            exit;
        }
        parent::get($context);
    }

    public function post(array $context) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $sql = "SELECT * FROM users WHERE username = :username AND password = MD5(:password)";
        $query = $this->pdo->prepare($sql);
        $query->bindValue("username", $username);
        $query->bindValue("password", $password);
        $query->execute();
        $user = $query->fetch();
        
        if ($user) {
            $_SESSION['is_logged'] = true;
            $_SESSION['username'] = $user['username'];

            header("Location: http://localhost/");
            exit;
        } else {
            $context['error'] = "Неверный логин или пароль";
            parent::get($context);
        }
    }
}