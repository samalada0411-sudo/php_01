<?php
require_once "../framework/BaseJujutsuController.php";

class CharacterController extends BaseJujutsuController {
    public $template = "_character.twig";
    
    public function get(array $context) {
        $id = $this->params[1] ?? $_GET['id'] ?? null;
        
        if (!$id) {
            http_response_code(404);
            echo "ID персонажа не указан";
            return;
        }
        
        $sql = "SELECT * FROM characters WHERE id = :id";
        $query = $this->pdo->prepare($sql);
        $query->bindValue("id", $id);
        $query->execute();
        $character = $query->fetch();
        
        if (!$character) {
            http_response_code(404);
            echo "Персонаж с ID=$id не найден";
            return;
        }
        
        $show = $_GET['show'] ?? '';
        
        $context['character'] = $character;
        $context['show_mode'] = $show;
        
        if ($show == 'image') {
            $this->title = $character['name'] . " — Картинка";
        } elseif ($show == 'info') {
            $this->title = $character['name'] . " — Полное описание";
        } else {
            $this->title = $character['name'];
        }
        
        parent::get($context);
    }
}