<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include ('conexion.php');

// Obtener los datos del producto
$id_producto = intval($_GET['id_producto']);
$sql = "SELECT * FROM producto WHERE id_Producto = $id_producto";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
} else {
    die("Producto no encontrado.");
}

// Procesar el formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_nombre = $conexion->real_escape_string($_POST['nombre']);
    $nuevo_precio = floatval($_POST['precio']);
    $nueva_imagen = $conexion->real_escape_string($_POST['imagen']);
    $nueva_descripcion = $conexion->real_escape_string($_POST['descripcion']);

    
    // Actualizar los datos en la base de datos
    $sql = "UPDATE producto SET 
    Nombre_p = '$nuevo_nombre', 
    precio_p = $nuevo_precio, 
    imagen_p = '$nueva_imagen', 
    descripcion_p = '$nueva_descripcion' 
     WHERE id_Producto = $id_producto";

    if ($conexion->query($sql) === TRUE) {
        echo "Producto actualizado correctamente.";
        
        header("Location: admin2.php");
        exit;
    }else{
        echo "Error al actualizar el producto: " . $conexion->error;
    }

}
$conexion->close();  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor de producto</title>

    <link rel="stylesheet" href="editarForm.css">
</head>
<body>
    <div class="form-container">
        <h1>Editar Producto</h1>
        <form method="POST">
            <label for="nombre">Nombre del producto</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['Nombre_p'], ENT_QUOTES); ?>" required>

            <label for="precio">Precio del producto</label>
            <input type="number" id="precio" name="precio" step="0.01" value="<?php echo $producto['precio_p']; ?>" required>

            <label for="imagen">URL de la Imagen</label>
            <input type="text" id="imagen" name="imagen" value="<?php echo htmlspecialchars($producto['imagen_p'], ENT_QUOTES); ?>" required>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($producto['descripcion_p'], ENT_QUOTES); ?></textarea>


            <button type="submit">Guardar Cambios</button>
        </form>
    </div>
</body>
</html>