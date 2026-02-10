<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include('conexion.php');

// Procesar el formulario si se envía 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $imagen = $conexion->real_escape_string($_POST['imagen']);
    $precio = floatval($_POST['precio']);
    $id_categoria = intval($_POST['id_categoria']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);


    // Insertar los datos en la tabla
    $sql = "INSERT INTO producto 
    (Nombre_p, imagen_p, precio_p, descripcion_p, id_categoria, estado)
    VALUES ('$nombre', '$imagen', $precio, '$descripcion', $id_categoria, 1)";

    if ($conexion->query($sql) === TRUE) {
    echo "Producto agregado correctamente.";
    // Redirigir a la página principal
    header("Location: admin2.php");
    exit;
    } else {
        echo "Error al agregar el producto: " . $conexion->error;
    }
    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="agregar.css">
</head>
<body>
    <div class="form-container">
        <h1>Agregar Producto</h1>
        <form method="POST">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="imagen">URL de la Imagen</label>
            <input type="text" id="imagen" name="imagen" required>

            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="categoria">Categoría</label>
            <select id="categoria" name="id_categoria" required>
                <?php
                $cats = $conexion->query("SELECT * FROM categorias");
                while ($c = $cats->fetch_assoc()):
                ?>
                    <option value="<?= $c['id_categoria'] ?>">
                        <?= ucfirst($c['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" required></textarea>

            <button type="submit">Agregar Producto</button>
        </form>
    </div>
</body>
</html>