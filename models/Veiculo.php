<?php
class Veiculo {
    private $conn;
    private $table_name = "veiculos";

    public $id;
    public $modelo;
    public $marca;
    public $ano;
    public $placa;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (modelo, marca, ano, placa) VALUES (:modelo, :marca, :ano, :placa)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":modelo", $this->modelo);
        $stmt->bindParam(":marca", $this->marca);
        $stmt->bindParam(":ano", $this->ano);
        $stmt->bindParam(":placa", $this->placa);

        if($stmt->execute()) return true;
        return false;
    }

    // READ
    public function read() {
        $query = "SELECT id, modelo, marca, ano, placa FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ ONE (Para carregar no formulário de edição)
    public function readOne() {
        $query = "SELECT id, modelo, marca, ano, placa FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->modelo = $row['modelo'];
            $this->marca = $row['marca'];
            $this->ano = $row['ano'];
            $this->placa = $row['placa'];
        }
    }

    // UPDATE
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET modelo = :modelo, marca = :marca, ano = :ano, placa = :placa WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":modelo", $this->modelo);
        $stmt->bindParam(":marca", $this->marca);
        $stmt->bindParam(":ano", $this->ano);
        $stmt->bindParam(":placa", $this->placa);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) return true;
        return false;
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) return true;
        return false;
    }
}
?>