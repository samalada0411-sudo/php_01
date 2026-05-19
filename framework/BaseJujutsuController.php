<?php
require_once "TwigBaseController.php";

class BaseJujutsuController extends TwigBaseController {
    public function getContext(): array {
        $context = parent::getContext();
        
        if ($this->pdo) {
            $query = $this->pdo->query("SELECT id, name FROM characters ORDER BY name");
            $context['characters_nav'] = $query->fetchAll();
        } else {
            $context['characters_nav'] = [];
        }
        
        $context['is_logged'] = $_SESSION['is_logged'] ?? false;
        $context['username'] = $_SESSION['username'] ?? '';
        
        $context['history'] = $_SESSION['history'] ?? [];
        
        return $context;
    }
}