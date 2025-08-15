<?php

require_once __DIR__ . "/../app/config/db.php";
require_once __DIR__ . "/../app/controllers/NoteController.php";

$db = new Database();
$pdo = $db->getConnection();

$noteModel = new Note($pdo);
$controller = new NoteController($noteModel);

$action = $_GET['action'] ?? 'index';

switch ($action) {
  case 'index':   $controller->index();   break;
  case 'create':  $controller->create();  break;
  case 'store':   $controller->store();   break;
  case 'edit':    $controller->edit();    break;
  case 'update':  $controller->update();  break;
  case 'destroy': $controller->destroy(); break;
  default:
    http_response_code(404);
    echo "Ruta no encontrada.";
}
