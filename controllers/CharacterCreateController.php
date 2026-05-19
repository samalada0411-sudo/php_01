<?php
require_once "../framework/BaseJujutsuController.php";

class CharacterCreateController extends BaseJujutsuController {
    public $template = "character_create.twig";
    public $title = "Добавление персонажа";

    public function get(array $context) {
        parent::get($context);
    }

    public function post(array $context) {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $info = $_POST['info'] ?? '';
        
        $image_url = '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $name_parts = pathinfo($_FILES['image']['name']);
            $ext = $name_parts['extension'] ?? 'jpg';
            $new_name = uniqid() . '.' . $ext;
            $upload_path = "../public/images/" . $new_name;
            
            if (!is_dir("../public/images")) {
                mkdir("../public/images", 0777, true);
            }
            
            move_uploaded_file($tmp_name, $upload_path);
            $image_url = "/images/" . $new_name;
        }
        
        $slug = preg_replace('/[^a-zA-Zа-яё0-9]+/u', '-', $name);
        $slug = strtolower(trim($slug, '-'));
        
        $sql = <<<EOL
            INSERT INTO characters(name, slug, description, info, image)
            VALUES(:name, :slug, :description, :info, :image)
        EOL;
        
        $query = $this->pdo->prepare($sql);
        $query->bindValue("name", $name);
        $query->bindValue("slug", $slug);
        $query->bindValue("description", $description);
        $query->bindValue("info", $info);
        $query->bindValue("image", $image_url);
        $query->execute();
        
        $context['message'] = "Персонаж «{$name}» успешно создан!";
        $context['id'] = $this->pdo->lastInsertId();
        
        $this->get($context);
    }
}