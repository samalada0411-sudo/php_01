<?php
require_once "../framework/BaseJujutsuController.php";

class CharacterUpdateController extends BaseJujutsuController {
    public $template = "character_create.twig";
    public $title = "Редактирование персонажа";

    public function get(array $context) {
        $id = $this->params[1] ?? null;
        
        $sql = "SELECT * FROM characters WHERE id = :id";
        $query = $this->pdo->prepare($sql);
        $query->bindValue("id", $id);
        $query->execute();
        $character = $query->fetch();
        
        if (!$character) {
            http_response_code(404);
            return;
        }
        
        $context['character'] = $character;
        $context['is_edit'] = true;
        
        parent::get($context);
    }

    public function post(array $context) {
        $id = $this->params[1] ?? null;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $info = $_POST['info'] ?? '';
        
        $image_url = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $name_parts = pathinfo($_FILES['image']['name']);
            $ext = $name_parts['extension'] ?? 'jpg';
            $new_name = uniqid() . '.' . $ext;
            
            if (!is_dir("../public/images")) {
                mkdir("../public/images", 0777, true);
            }
            
            move_uploaded_file($tmp_name, "../public/images/$new_name");
            $image_url = "/images/$new_name";
        }
        
        $slug = preg_replace('/[^a-zA-Zа-яё0-9]+/u', '-', $name);
        $slug = strtolower(trim($slug, '-'));
        
        $sql = <<<EOL
            UPDATE characters 
            SET name = :name, slug = :slug, description = :description, 
                info = :info, image = :image
            WHERE id = :id
        EOL;
        
        $query = $this->pdo->prepare($sql);
        $query->bindValue("id", $id);
        $query->bindValue("name", $name);
        $query->bindValue("slug", $slug);
        $query->bindValue("description", $description);
        $query->bindValue("info", $info);
        $query->bindValue("image", $image_url);
        $query->execute();
        
        header("Location: /character/$id");
        exit;
    }
}