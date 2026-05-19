<?php
require_once "../framework/BaseJujutsuController.php";

class Controller404 extends BaseJujutsuController {
    public $template = "404.twig";
    public $title = "Страница не найдена";
    
    public function get(array $context) {
        http_response_code(404);
        parent::get($context);
    }
}