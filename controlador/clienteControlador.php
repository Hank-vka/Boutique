<?php
require_once "modelos/clienteDAO.php";

$clienteDAO = new ClienteDAO();

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'agregar':
            $clienteDAO->agregarCliente($_POST['nombre'], $_POST['apellido'], $_POST['telefono'], $_POST['email'], $_POST['direccion']);
            break;
        case 'editar':
            $clienteDAO->editarCliente($_POST['id_cliente'], $_POST['nombre'], $_POST['apellido'], $_POST['telefono'], $_POST['email'], $_POST['direccion']);
            break;
        case 'eliminar':
            $clienteDAO->eliminarCliente($_POST['id_cliente']);
            break;
    }

    header("Location: ../vistas/cliente.php");
    exit;
}
?>
