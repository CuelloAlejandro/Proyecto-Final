<?php
include 'conexion.php';


if (!isset($_GET['id'])) {
    echo "Producto no especificado.";
    exit;
}

$id = intval($_GET['id']);

// Consultar producto
$sql = "SELECT * FROM producto WHERE id_Producto = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Producto no encontrado.";
    exit;
}

$producto = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Producto</title>
    <link rel="stylesheet" href="main1.css">

    <style>
        .contenedor-ver {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        .contenedor-ver img {
            width: 300px;
            display: block;
            margin: auto;
        }
        .titulo {
            text-align: center;
            margin-bottom: 20px;
        }
        .info {
            margin-top: 20px;
            font-size: 18px;
        }
        .volver {
            margin-top: 20px;
            display: block;
            text-align: center;
        }
        .btn-volver {
            padding: 10px 20px;
            background: #333;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-volver:hover {
            background: #000;
        }
    </style>
</head>
<body>

<div class="contenedor-ver">

    <h2 class="titulo"><?= $producto['Nombre_p'] ?></h2>

    <img src="<?= $producto['imagen_p'] ?>" alt="<?= $producto['Nombre_p'] ?>">

    <div class="info">
        <p><strong>Precio:</strong> $<?= $producto['precio_p'] ?></p>
        <p><strong>Descripción:</strong></p>
        <p><?= nl2br($producto['descripcion_p']) ?></p>
    </div>

    <div class="volver">
        <a class="btn-volver" href="index.php">Volver</a>
    </div>

</div>

</body>
</html>
