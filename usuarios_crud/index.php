<?php
include("conexion.php");

// Consultar usuarios
$sql = "SELECT * FROM usuarios";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #333;
            color: #fff;
        }
        a {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-editar {
            background: #28a745;
            color: white;
        }
        .btn-eliminar {
            background: #dc3545;
            color: white;
        }
        .btn-nuevo {
            display: inline-block;
            margin-bottom: 15px;
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Gestión de Usuarios</h1>
    <a href="crear.php" class="btn-nuevo">+ Nuevo Usuario</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php while($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['email']; ?></td>
            <td><?php echo $fila['rol']; ?></td>
            <td>
                <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn-editar">Editar</a>
                <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
