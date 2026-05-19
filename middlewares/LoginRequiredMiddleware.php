<?php
require_once "../framework/BaseMiddleware.php";

class LoginRequiredMiddleware extends BaseMiddleware {
    public function apply(BaseController $controller, array $context) {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        $publicPaths = ['/login', '/logout'];
        
        if (in_array($path, $publicPaths)) {
            return;
        }
        
        $is_logged = $_SESSION['is_logged'] ?? false;
        
        if (!$is_logged) {
            header("Location: /login");
            exit;
        }
    }
}