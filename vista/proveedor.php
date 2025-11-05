<?php
require_once "../../modelos/proveedorDAO.php";
$dao = new ProveedorDAO();
$proveedores = $dao->listarProveedores();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de Proveedores</title>
</head>
<body>
    <h1>Listado de Proveedores</h1>
    <form action="../../controlador/proveedoresControlador.php" method="post">
        <input type="hidden" name="accion" value="agregar">
        <input type="text" name="nombre_proveedor" placeholder="Nombre" required>
        <input type="text" name="contacto" placeholder="Contacto">
        <input type="text" name="telefono" placeholder="Teléfono">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="direccion" placeholder="Dirección">
        <button type="submit">Agregar</button>
    </form>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th><th>Nombre</th><th>Contacto</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th>Acciones</th>
        </tr>
        <?php foreach ($proveedores as $p): ?>
        <tr>
            <td><?= $p['id_proveedor'] ?></td>
            <td><?= $p['nombre_proveedor'] ?></td>
            <td><?= $p['contacto'] ?></td>
            <td><?= $p['telefono'] ?></td>
            <td><?= $p['email'] ?></td>
            <td><?= $p['direccion'] ?></td>
            <td>
                <form action="../../controlador/proveedoresControlador.php" method="post" style="display:inline;">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_proveedor" value="<?= $p['id_proveedor'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
