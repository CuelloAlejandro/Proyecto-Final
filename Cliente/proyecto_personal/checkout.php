<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'conexion.php';

// Verificar carrito vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<script>alert('Tu carrito está vacío.'); window.location.href='carrito.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreCliente     = isset($_POST['nombre_cliente']) ? htmlspecialchars($_POST['nombre_cliente']) : '';
    $direccionCliente  = isset($_POST['direccion_cliente']) ? htmlspecialchars($_POST['direccion_cliente']) : '';
    $telefonoCliente   = isset($_POST['telefono_cliente']) ? htmlspecialchars($_POST['telefono_cliente']) : '';

    if (!ctype_digit($telefonoCliente)) {
    echo "<script>
        alert('El número de teléfono solo debe contener números.');
        window.history.back();
    </script>";
    exit;
    }

    if (empty($nombreCliente) || empty($direccionCliente) || empty($telefonoCliente)) {
        echo "<script>alert('Todos los campos son obligatorios.');</script>";
    } else {

        try {
            $conn->begin_transaction();

            $sqlPedido = "INSERT INTO pedidos (fecha, nombre_cliente, direccion_cliente, telefono_cliente)
                          VALUES (NOW(), ?, ?, ?)";
            $stmtPedido = $conn->prepare($sqlPedido);
            $stmtPedido->bind_param('sss', $nombreCliente, $direccionCliente, $telefonoCliente);
            $stmtPedido->execute();

            if ($stmtPedido->affected_rows <= 0) {
                throw new Exception("No se pudo insertar el pedido.");
            }

            $idPedido = $conn->insert_id;

            $sqlDetalle = "INSERT INTO detalle_compras (id_pedido, id_producto, nombre_producto, cantidad, precio_unitario)
                           VALUES (?, ?, ?, ?, ?)";
            $stmtDetalle = $conn->prepare($sqlDetalle);

            foreach ($_SESSION['carrito'] as $idProducto => $producto) {
                $nombreProducto = $producto['nombre'];
                $cantidad = $producto['cantidad'];
                $precio = $producto['precio'];

                $stmtDetalle->bind_param(
                    'iisid',
                    $idPedido,
                    $idProducto,
                    $nombreProducto,
                    $cantidad,
                    $precio
                );

                $stmtDetalle->execute();
            }

            $conn->commit();

            unset($_SESSION['carrito']);

            echo "<script>alert('Compra realizada con éxito. ¡Gracias por tu compra!'); window.location.href='index.php';</script>";

        } catch (Exception $e) {
            $conn->rollback();
            echo "<script>alert('Hubo un error al procesar tu compra: " . $e->getMessage() . "'); window.location.href='carrito.php';</script>";
        }
    }
} else {
    
    ?>
    <html lang="en"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Checkout - Indumentaria Villa Ana</title>
        <link rel="stylesheet" href="main1.css">
    </head>
    <body>
        <div class="wrapper">
            <aside>
                <header>
                    <h1 class="logo">Tecnologia Villa Ana</h1>
                </header>
                <nav>
                    <ul>
                        <li>
                            <a class="button-volver" href="carrito.php">
                                <i class="bi bi-cart-fill"></i>Volver al carrito
                            </a>
                        </li>
                    </ul>
                </nav>

                <footer>
                    <p class="info-footer">DERECHOS RESERVADOS</p>
                </footer>
            </aside>

            <main>
                <h2>Detalles de Compra</h2>

                <?php if (!empty($_SESSION['carrito'])): ?>
                    <table>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                        </tr>
                        <?php
                        $totalCarrito = 0;
                        foreach ($_SESSION['carrito'] as $producto):
                            $totalProducto = $producto['precio'] * $producto['cantidad'];
                            $totalCarrito += $totalProducto;
                        ?>
                            <tr>
                                <td><?= $producto['nombre'] ?></td>
                                <td><?= $producto['precio'] ?> $</td>
                                <td><?= $producto['cantidad'] ?></td>
                                <td><?= $totalProducto ?> $</td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <p>Total del carrito: <?= $totalCarrito ?> $</p>

                <?php else: ?>

                    <p>No hay productos en tu carrito.</p>

                <?php endif; ?>

                <form method="POST" action="checkout.php">
                    <label for="nombre_cliente">Nombre:</label>
                    <input type="text" id="nombre_cliente" name="nombre_cliente" required>

                    <label for="direccion_cliente">Dirección:</label>
                    <textarea id="direccion_cliente" name="direccion_cliente" required></textarea>

                    <label for="telefono_cliente">Teléfono:</label>
                    <input 
                    type="text"
                    id="telefono_cliente"
                    name="telefono_cliente"
                    pattern="[0-9]+"
                    title="El teléfono solo debe contener números"
                    required
                    >

                    <button type="submit">Confirmar Compra</button>
                </form>
            </main>
        </div>
    </body>
    </html>
    <?php
}
?>
