<?php
require_once "../framework/BaseController.php";

class CharacterDeleteController extends BaseController {
    public function post(array $context) {
        $id = $this->params[1] ?? null;
        
        if ($id) {
            $sql = "DELETE FROM characters WHERE id = :id";
            $query = $this->pdo->prepare($sql);
            $query->bindValue("id", $id);
            $query->execute();
        }
        
        header("Location: /");
        exit;
    }
}