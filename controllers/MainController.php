<?php
require_once "../framework/BaseJujutsuController.php";

class MainController extends BaseJujutsuController {
    public $template = "main.twig";
    public $title = "Магическая битва — Главная";

    public function get(array $context) {
        $query = $this->pdo->query("SELECT id, name, image, description FROM characters ORDER BY name");
        $context['characters'] = $query->fetchAll();
        
        parent::get($context);
    }
}