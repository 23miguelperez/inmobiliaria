<?php 
include 'config.php'; 
if ($_SESSION['rol'] !== 'vendedor') { header("Location: index.php"); }
?>
<div class="form-container">
    <h3>Publicar nuevo piso</h3>
    <form method="POST">
        <input type="text" name="direccion" placeholder="Dirección del piso" required>
        <input type="number" name="precio" placeholder="Precio (€)" required>
        <textarea name="descripcion" placeholder="Descripción"></textarea>
        <button type="submit" name="publicar">Subir Piso</button>
    </form>
</div>

<?php
if (isset($_POST['publicar'])) {
    $dir = $_POST['direccion'];
    $pre = $_POST['precio'];
    $desc = $_POST['descripcion'];
    $vend_id = $_SESSION['id'];

    $sql = "INSERT INTO pisos (direccion, precio, descripcion, id_vendedor) VALUES ('$dir', '$pre', '$desc', '$vend_id')";
    mysqli_query($conn, $sql);
    echo "Piso publicado con éxito.";
}
?>
