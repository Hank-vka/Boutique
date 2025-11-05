<?php
require_once "modelos/conexion.php";

class ClienteDAO {
    private $conn;

    public function __construct() {
        $this->conn = new Conexion();
    }

    public function listarClientes() {
        $sql = "SELECT * FROM clientes";
        return $this->conn->consultar($sql);
    }

    public function agregarCliente($nombre, $apellido, $telefono, $email, $direccion) {
        $sql = "INSERT INTO clientes (nombre, apellido, telefono, email, direccion)
                VALUES (?, ?, ?, ?, ?)";
        return $this->conn->ejecutar($sql, [$nombre, $apellido, $telefono, $email, $direccion]);
    }

    public function editarCliente($id_cliente, $nombre, $apellido, $telefono, $email, $direccion) {
        $sql = "UPDATE clientes SET nombre=?, apellido=?, telefono=?, email=?, direccion=?
                WHERE id_cliente=?";
        return $this->conn->ejecutar($sql, [$nombre, $apellido, $telefono, $email, $direccion, $id_cliente]);
    }

    public function eliminarCliente($id_cliente) {
        $sql = "DELETE FROM clientes WHERE id_cliente=?";
        return $this->conn->ejecutar($sql, [$id_cliente]);
    }

    public function obtenerCliente($id_cliente) {
        $sql = "SELECT * FROM clientes WHERE id_cliente=?";
        return $this->conn->consultar($sql, [$id_cliente]);
    }
}
?>
