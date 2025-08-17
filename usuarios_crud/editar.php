<?php
include("conexion.php");

$mensaje = "";

// Verificar si viene el ID en la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consultar el usuario
    $sql = "SELECT * FROM usuarios WHERE id=$id";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
    } else {
        die("Usuario no encontrado");
    }
}

// Actualizar usuario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];

    // Verificar si el usuario quiere cambiar la contraseña
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', password='$password', rol='$rol' WHERE id=$id";
    } else {
        $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', rol='$rol' WHERE id=$id";
    }

    if ($conexion->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        $mensaje = "Error al actualizar: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            width: 400px;
            margin: auto;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        a {
            display: block;
            margin-top: 10px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <form method="POST" action="">
        <h2>Editar Usuario</h2>
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>

        <label>Nueva Contraseña (opcional):</label>
        <input type="password" name="password">

        <label>Rol:</label>
        <select name="rol" required>
            <option value="usuario" <?php if($usuario['rol']=="usuario") echo "selected"; ?>>Usuario</option>
            <option value="admin" <?php if($usuario['rol']=="admin") echo "selected"; ?>>Administrador</option>
        </select>

        <button type="submit">Actualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
    <?php if ($mensaje != "") { echo "<p style='color:red; text-align:center;'>$mensaje</p>"; } ?>
</body>
</html>