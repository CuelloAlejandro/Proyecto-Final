<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include('conexion.php');


$sql = "SELECT 
            p.id_pedido,
            p.fecha,
            p.nombre_cliente,
            p.direccion_cliente,
            p.telefono_cliente,
            d.id_detalle,
            d.nombre_producto,
            d.cantidad,
            d.precio_unitario
        FROM pedidos p
        LEFT JOIN detalle_compras d ON p.id_pedido = d.id_pedido
        ORDER BY p.fecha DESC";

$result = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos y Detalles</title>
    <link rel="stylesheet" href="css/pedidos.css">

    
    <script src="https://unpkg.com/xlsx@0.16.9/dist/xlsx.full.min.js"></script>
    <script src="https://unpkg.com/file-saverjs@latest/FileSaver.min.js"></script>
    <script src="https://unpkg.com/tableexport@latest/dist/js/tableexport.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Pedidos y Detalles</h1>
        <table id="tabla">
            <button id="btnExportar" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Exportar datos a Excel
            </button>
            <thead>
                <tr>
                    <th>ID Pedido</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Direccion</th>
                    <th>Telefono</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total Producto</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id_pedido']; ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['direccion_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['telefono_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_producto']); ?></td>
                        <td><?php echo $row['cantidad']; ?></td>
                        <td>$<?php echo number_format($row['precio_unitario'], 2); ?></td>
                        <td>$<?php echo number_format($row['cantidad'] * $row['precio_unitario'], 2); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>



    
<script>
    const $btnExportar = document.querySelector("#btnExportar"),
        $tabla = document.querySelector("#tabla");

    $btnExportar.addEventListener("click", function() {
        let tableExport = new TableExport($tabla, {
            exportButtons: false, 
            filename: "Reporte de pedidos", 
            sheetname: "Reporte de pedidos",
        });
        let datos = tableExport.getExportData();
        let preferenciasDocumento = datos.tabla.xlsx;
        tableExport.export2file(preferenciasDocumento.data, preferenciasDocumento.mimeType, preferenciasDocumento.filename, preferenciasDocumento.fileExtension, preferenciasDocumento.merges, preferenciasDocumento.RTL, preferenciasDocumento.sheetname);
    });
</script>
</body>
</html>

