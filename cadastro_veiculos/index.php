<?php
require_once 'controllers/VeiculoController.php';

$controller = new VeiculoController();

// Captura a ação da URL, definindo 'listar' como padrão se nenhuma for informada
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

switch ($action) {
    case 'cadastrar':
        $controller->cadastrar();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'deletar':
        $controller->deletar();
        break;
    case 'listar':
    default:
        $controller->listar();
        break;
}
?>