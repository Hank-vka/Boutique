<?php
require_once "modelos/conexion.php";

class ProveedorDAO {
    private $conn;

    public function __construct() {
        $this->conn = new Conexion();
    }

    public function listarProveedores() {
        $sql = "SELECT * FROM proveedores";
        return $this->conn->consultar($sql);
    }

    public function agregarProveedor($nombre_proveedor, $contacto, $telefono, $email, $direccion) {
        $sql = "INSERT INTO proveedores (nombre_proveedor, contacto, telefono, email, direccion)
                VALUES (?, ?, ?, ?, ?)";
        return $this->conn->ejecutar($sql, [$nombre_proveedor, $contacto, $telefono, $email, $direccion]);
    }

    public function editarProveedor($id_proveedor, $nombre_proveedor, $contacto, $telefono, $email, $direccion) {
        $sql = "UPDATE proveedores SET nombre_proveedor=?, contacto=?, telefono=?, email=?, direccion=?
                WHERE id_proveedor=?";
        return $this->conn->ejecutar($sql, [$nombre_proveedor, $contacto, $telefono, $email, $direccion, $id_proveedor]);
    }

    public function eliminarProveedor($id_proveedor) {
        $sql = "DELETE FROM proveedores WHERE id_proveedor=?";
        return $this->conn->ejecutar($sql, [$id_proveedor]);
    }

    public function obtenerProveedor($id_proveedor) {
        $sql = "SELECT * FROM proveedores WHERE id_proveedor=?";
        return $this->conn->consultar($sql, [$id_proveedor]);
    }
}
?>
