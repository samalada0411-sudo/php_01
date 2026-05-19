<?php
require_once "../framework/BaseController.php";

class LogoutController extends BaseController {
    public function get(array $context) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION = [];
        session_destroy();
        
        header("Location: /login");
        exit;
    }
}