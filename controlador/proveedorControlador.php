<?php
require_once "modelos/proveedorDAO.php";

$proveedorDAO = new ProveedorDAO();

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'agregar':
            $proveedorDAO->agregarProveedor($_POST['nombre_proveedor'], $_POST['contacto'], $_POST['telefono'], $_POST['email'], $_POST['direccion']);
            break;
        case 'editar':
            $proveedorDAO->editarProveedor($_POST['id_proveedor'], $_POST['nombre_proveedor'], $_POST['contacto'], $_POST['telefono'], $_POST['email'], $_POST['direccion']);
            break;
        case 'eliminar':
            $proveedorDAO->eliminarProveedor($_POST['id_proveedor']);
            break;
    }

    header("Location: ../vistas/proveedor.php");
    exit;
}
?>
