<?php
require_once "../../modelos/clienteDAO.php";
$dao = new ClienteDAO();
$clientes = $dao->listarClientes();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de Clientes</title>
</head>
<body>
    <h1>Listado de Clientes</h1>
    <form action="../../controlador/clienteControlador.php" method="post">
        <input type="hidden" name="accion" value="agregar">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="direccion" placeholder="Dirección">
        <button type="submit">Agregar</button>
    </form>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th><th>Nombre</th><th>Apellido</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th>Acciones</th>
        </tr>
        <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['id_cliente'] ?></td>
            <td><?= $c['nombre'] ?></td>
            <td><?= $c['apellido'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td><?= $c['email'] ?></td>
            <td><?= $c['direccion'] ?></td>
            <td>
                <form action="../../controlador/clientesControlador.php" method="post" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_cliente" value="<?= $c['id_cliente'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
