<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InmoTech | Portal Inmobiliario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVEGACIÓN DINÁMICA -->
    <nav class="navbar">
        <div class="logo">Inmo<span>Tech</span></div>
        <ul class="menu">
            <li><a href="index.php">Inicio</a></li>
            
            <?php if(isset($_SESSION['rol'])): ?>
                <!-- Menú según el Rol -->
                <?php if($_SESSION['rol'] == 'admin'): ?>
                    <li><a href="admin.php">Panel Admin</a></li>
                <?php endif; ?>
                
                <?php if($_SESSION['rol'] == 'vendedor'): ?>
                    <li><a href="vendedor_piso.php">Publicar Piso</a></li>
                <?php endif; ?>

                <li class="user-info">Hola, <b><?php echo $_SESSION['nombre']; ?></b></li>
                <li><a href="logout.php" class="btn-logout">Salir</a></li>
            <?php else: ?>
                <!-- Menú para invitados -->
                <li><a href="login.php">Login</a></li>
                <li><a href="registro.php" class="btn-login">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- CABECERA -->
    <header class="hero">
        <h1>Tu nuevo hogar te espera</h1>
        <p>Explora los mejores pisos disponibles en la red</p>
    </header>

    <!-- LISTADO DE PISOS -->
    <main class="container">
        <h2 class="section-title">Pisos Disponibles</h2>
        
        <div class="grid-pisos">
            <?php
            // Consulta: Solo mostramos pisos que NO estén vendidos
            $query = "SELECT * FROM pisos WHERE vendido = FALSE";
            $resultado = mysqli_query($conn, $query);

            if (mysqli_num_rows($resultado) > 0):
                while($piso = mysqli_fetch_assoc($resultado)): 
            ?>
                <div class="piso-card">
                    <div class="piso-img"></div>
                    <div class="piso-info">
                        <h3><?php echo $piso['direccion']; ?></h3>
                        <p class="precio"><?php echo number_format($piso['precio'], 0, ',', '.'); ?> €</p>
                        <p class="desc"><?php echo $piso['descripcion']; ?></p>
                        
                        <?php if(isset($_SESSION['rol'])): ?>
                            <?php if($_SESSION['rol'] == 'comprador'): ?>
                                <form method="POST" action="comprar.php">
                                    <input type="hidden" name="id_piso" value="<?php echo $piso['id']; ?>">
                                    <button type="submit" class="btn-comprar">Comprar Piso</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="aviso">Loguéate como comprador para adquirir este piso.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php 
                endwhile; 
            else:
                echo "<p>No hay pisos disponibles en este momento.</p>";
            endif;
            ?>
        </div>
    </main>

</body>
</html>
