<?php
abstract class BaseController {
    public PDO $pdo;
    public array $params = [];

    public function setPDO(PDO $pdo) { 
        $this->pdo = $pdo;
    }

    public function setParams(array $params) {
        $this->params = $params;
    }

    public function getContext(): array {
        return [];
    }

    public function process_response() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(60 * 60 * 10);
            session_start();
        }
       
        $this->addToHistory();
        
        $method = $_SERVER['REQUEST_METHOD'];
        $context = $this->getContext();
        
        if ($method == 'GET') {
            $this->get($context);
        } else if ($method == 'POST') {
            $this->post($context);
        }
    }
    
    protected function addToHistory() {
        $currentUrl = $_SERVER['REQUEST_URI'];
        
        if (!isset($_SESSION['history'])) {
            $_SESSION['history'] = [];
        }
        
        if (!isset($_SESSION['history'][0]) || $_SESSION['history'][0] !== $currentUrl) {
            array_unshift($_SESSION['history'], $currentUrl);
        }
       
        $_SESSION['history'] = array_slice($_SESSION['history'], 0, 10);
    }

    public function get(array $context) {}
    public function post(array $context) {}
}