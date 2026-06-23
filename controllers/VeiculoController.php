<?php
require_once 'config/Database.php';
require_once 'models/Veiculo.php';

class VeiculoController {
    private $db;
    private $veiculo;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->veiculo = new Veiculo($this->db);
    }

    public function listar() {
        $stmt = $this->veiculo->read();
        require_once 'views/listar.php';
    }

    public function cadastrar() {
        if ($_POST) {
            $this->veiculo->modelo = $_POST['modelo'];
            $this->veiculo->marca = $_POST['marca'];
            $this->veiculo->ano = $_POST['ano'];
            $this->veiculo->placa = $_POST['placa'];

            if ($this->veiculo->create()) {
                header("Location: index.php?action=listar&msg=success_create");
            } else {
                header("Location: index.php?action=listar&msg=error");
            }
            exit();
        }
        require_once 'views/cadastrar.php';
    }

    public function editar() {
        if ($_POST) {
            $this->veiculo->id = $_POST['id'];
            $this->veiculo->modelo = $_POST['modelo'];
            $this->veiculo->marca = $_POST['marca'];
            $this->veiculo->ano = $_POST['ano'];
            $this->veiculo->placa = $_POST['placa'];

            if ($this->veiculo->update()) {
                header("Location: index.php?action=listar&msg=success_update");
            } else {
                header("Location: index.php?action=listar&msg=error");
            }
            exit();
        } else {
            $this->veiculo->id = $_GET['id'];
            $this->veiculo->readOne();
            require_once 'views/editar.php';
        }
    }

    public function deletar() {
        if ($_GET['id']) {
            $this->veiculo->id = $_GET['id'];
            if ($this->veiculo->delete()) {
                header("Location: index.php?action=listar&msg=success_delete");
            } else {
                header("Location: index.php?action=listar&msg=error");
            }
            exit();
        }
    }
}
?>