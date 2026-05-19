<?php
require_once "../framework/BaseJujutsuController.php";

class SearchController extends BaseJujutsuController {
    public $template = "search.twig";
    public $title = "Поиск персонажей";

    public function get(array $context) {

        $search_name = $_GET['name'] ?? '';
        $search_description = $_GET['description'] ?? '';
        
        $sql = "SELECT * FROM characters WHERE 1=1";
        $params = [];
        
        if (!empty($search_name)) {
            $sql .= " AND name LIKE :name";
            $params['name'] = "%$search_name%";
        }
        
        if (!empty($search_description)) {
            $sql .= " AND description LIKE :description";
            $params['description'] = "%$search_description%";
        }
        
        $sql .= " ORDER BY name";
        
        $query = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $query->bindValue(":$key", $value);
        }
        $query->execute();
        
        $context['characters'] = $query->fetchAll();
        $context['search_name'] = $search_name;
        $context['search_description'] = $search_description;
        
        parent::get($context);
    }
}