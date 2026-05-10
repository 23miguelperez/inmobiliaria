<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Registro - InmoTech</title>
</head>
<body>
    <div class="form-container">
        <h2>Crear cuenta</h2>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="tipo">
                <option value="comprador">Quiero Comprar</option>
                <option value="vendedor">Quiero Vender</option>
            </select>
            <button type="submit" name="registrar">Registrarse</button>
        </form>

        <?php
        if (isset($_POST['registrar'])) {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $tipo = $_POST['tipo'];

            $sql = "INSERT INTO usuarios (nombre, email, password, tipo_usuario) VALUES ('$nombre', '$email', '$pass', '$tipo')";
            if (mysqli_query($conn, $sql)) {
                echo "<p>Registro con éxito. <a href='login.php'>Loguéate aquí</a></p>";
            }
        }
        ?>
    </div>
</body>
</html>
