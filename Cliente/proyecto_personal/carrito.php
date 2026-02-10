<?php
session_start();


if (isset($_GET['limpiar']) && $_GET['limpiar'] == 1) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit;
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_GET['agregar']) && !empty($_GET['agregar'])) {
    $id = intval($_GET['agregar']);
    $nombre = isset($_GET['nombre']) ? htmlspecialchars($_GET['nombre']) : 'Producto';
    $precio = isset($_GET['precio']) ? floatval($_GET['precio']) : 0;

    if ($id > 0 && $precio > 0) {
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad']++;
        } else {
            $_SESSION['carrito'][$id] = [
                'nombre' => $nombre,
                'precio' => $precio,
                'cantidad' => 1
            ];
        }
    }

    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
    <link rel="stylesheet" href="main1.css?v=15">
</head>

<body>
<div class="wrapper">
    <aside>
        <header>
            <h1 class="logo">Tecnología Villa Ana</h1>
        </header>

        <nav>
            <ul>
                <li>
                    <a class="button-volver" href="index.php">
                        Volver a la tienda
                    </a>
                </li>
            </ul>
        </nav>

        <footer>
            <p class="info-footer">DERECHOS RESERVADOS</p>
        </footer>
    </aside>

    <main>
        <h2 class="titulo-principal">Tu Carrito</h2>

        <?php if (!empty($_SESSION['carrito'])): ?>

            <table class="tabla-carrito">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                </tr>

                <?php
                $totalCarrito = 0;
                foreach ($_SESSION['carrito'] as $id => $producto):
                    $totalProducto = $producto['precio'] * $producto['cantidad'];
                    $totalCarrito += $totalProducto;
                ?>
                <tr>
                    <td><?= $producto['nombre']; ?></td>
                    <td><?= $producto['precio']; ?> $</td>
                    <td><?= $producto['cantidad']; ?></td>
                    <td><?= $totalProducto; ?> $</td>
                </tr>
                <?php endforeach; ?>
            </table>

            <p class="total-carrito">Total del carrito: <?= $totalCarrito; ?> $</p>

            <div class="contenedor-botones-carrito">
                <a href="checkout.php" class="boton-comprar">Proceder a la Compra</a>
                <a href="carrito.php?limpiar=1" class="boton-limpiar">Limpiar Carrito</a>
            </div>

        <?php else: ?>
            <p>No hay productos en tu carrito.</p>
        <?php endif; ?>
    </main>
</div>

</body>
</html>
