<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../vendor/autoload.php";
require_once "../framework/autoload.php";

require_once "../framework/BaseMiddleware.php";
require_once "../middlewares/LoginRequiredMiddleware.php";

require_once "../controllers/MainController.php";
require_once "../controllers/CharacterController.php";
require_once "../controllers/CharacterCreateController.php";
require_once "../controllers/CharacterDeleteController.php";
require_once "../controllers/CharacterUpdateController.php";
require_once "../controllers/SearchController.php";
require_once "../controllers/LoginController.php";
require_once "../controllers/LogoutController.php";
require_once "../controllers/Controller404.php";

$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader, ['cache' => false, 'debug' => true]);
$twig->addExtension(new \Twig\Extension\DebugExtension());

$pdo = new PDO("mysql:host=localhost;dbname=jujutsu_db;charset=utf8", "root", "");

$router = new Router($twig, $pdo);

$router->add("/login", LoginController::class);
$router->add("/logout", LogoutController::class);

$router->add("/", MainController::class)->middleware(new LoginRequiredMiddleware());
$router->add("/character/(\d+)/edit", CharacterUpdateController::class)->middleware(new LoginRequiredMiddleware());
$router->add("/character/(\d+)/delete", CharacterDeleteController::class)->middleware(new LoginRequiredMiddleware());
$router->add("/character/(\d+)", CharacterController::class)->middleware(new LoginRequiredMiddleware());
$router->add("/character-create", CharacterCreateController::class)->middleware(new LoginRequiredMiddleware());
$router->add("/search", SearchController::class)->middleware(new LoginRequiredMiddleware());

$router->get_or_default("Controller404");