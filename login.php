<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Login - InmoTech</title>
</head>
<body>
    <div class="form-container">
        <h2>Iniciar Sesión</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" name="entrar">Entrar</button>
        </form>

        <?php
        if (isset($_POST['entrar'])) {
            $email = $_POST['email'];
            $pass = $_POST['password'];

            $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE email = '$email'");
            $user = mysqli_fetch_assoc($res);

            if ($user && password_verify($pass, $user['password'])) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['rol'] = $user['tipo_usuario'];
                $_SESSION['nombre'] = $user['nombre'];
                header("Location: index.php");
            } else {
                echo "<p style='color:red;'>Datos incorrectos</p>";
            }
        }
        ?>
    </div>
</body>
</html>
