<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include 'conexion.php';

$categoria = $_GET['categoria'] ?? '';
$buscar    = $_GET['buscar'] ?? '';
$estado    = $_GET['estado'] ?? ''; 

$pagina    = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$porPagina = 8;
$offset    = ($pagina - 1) * $porPagina;


$where = [];

if ($categoria !== '') {
    $categoriaSeguro = $conexion->real_escape_string($categoria);
    $where[] = "c.nombre = '$categoriaSeguro'";
}

if ($buscar !== '') {
    $buscarSeguro = $conexion->real_escape_string($buscar);
    $where[] = "p.Nombre_p LIKE '%$buscarSeguro%'";
}


if ($estado !== '') {
    $estadoSeguro = intval($estado);
    $where[] = "p.estado = $estadoSeguro";
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';


$sqlTotal = "
SELECT COUNT(*) total
FROM producto p
JOIN categorias c ON p.id_categoria = c.id_categoria
$whereSQL
";
$resTotal = $conexion->query($sqlTotal);
$totalProductos = $resTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalProductos / $porPagina);


$sql = "
SELECT p.*, c.nombre AS categoria
FROM producto p
JOIN categorias c ON p.id_categoria = c.id_categoria
$whereSQL
LIMIT $porPagina OFFSET $offset
";

$result = $conexion->query($sql);
$productos = [];
if ($result->num_rows) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnologia Villa Ana</title>
    <link rel="stylesheet" href="main2.css">
</head>
<body>

<div class= "wrapper">

<aside> 
    <header>
        <h1 class= "logo">Tecnologia Villa Ana</h1>
    </header>
    <nav>
    <ul class="menu">
        <li>
            <a href="?categoria=" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Todos los Productos</a>
        </li>
        <li>
            <a href="?categoria=auricular" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Auriculares</a>
        </li>
        <li>
            <a href="?categoria=monitor" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Monitores</a>
        </li>
        <li>
            <a href="?categoria=teclado" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Teclados</a>
        </li>
        <li>
            <a href="?categoria=mouse" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Mouses</a>
        </li>
        <li>
            <a href="?categoria=pantalon" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i></a>
        </li>

        <li>
        <a href="mostrar_pedidos.php" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i>Mostrar Pedidos</a>
        </li>
        <li>
        <a href="agregar_producto.php" class="button-menu"><i class="bi bi-hand-index-thumb-fill"></i> Agregar un producto</a>
        </li>
        <li>
        <a href="registro.php" class="button-menu">
        <i class="bi bi-person-plus-fill"></i> Registrar Administrador
        </a>
        </li>

        <li>
        <a href="logout.php">Cerrar sesión</a>
        </li>
    </ul>
    </nav>

    <footer>
    <div class="footer-icons contacto">
        <p><strong>Contacto</strong></p>
        <p>📧 tecnologia@villana.com</p>
        <p>📞 +54 9 351 123 4567</p>
        <p>📍 Calle 9 de Julio 250, Villa Ana, Santa Fe</p>

        <small>
            🔒 Sitio protegido mediante validación de datos,
            control de sesiones y consultas seguras a la base de datos.
        </small>
    </div>
</footer>

</aside>

<main>
    <h2 class="titulo-principal">Menu Administrador</h2>

    <form method="GET" style="margin-bottom:1.5rem;">
    <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoria) ?>">

    <input type="text"
           name="buscar"
           placeholder="Buscar producto..."
           value="<?= htmlspecialchars($buscar) ?>">

    <select name="estado">
        <option value="">Todos</option>
        <option value="1" <?= $estado === '1' ? 'selected' : '' ?>>Activos</option>
        <option value="0" <?= $estado === '0' ? 'selected' : '' ?>>Dados de baja</option>
    </select>

    <button type="submit">Filtrar</button>
</form>

    <div class="contenedor-productos">
    <?php foreach ($productos as $producto): ?>
    <div class="producto">
        <div class="imagen-contenedor">
            <img class="imagen-producto" src="<?php echo $producto['imagen_p']; ?>" alt="<?php echo $producto['Nombre_p']; ?>">
        </div>
        <div class="detalle-producto">
            <h3 class="nombre-producto"><?php echo $producto['Nombre_p']; ?></h3>
            <p class="precio-producto"><?php echo $producto['precio_p']; ?> $</p>
            
            <p class="estado-producto">
                Estado:
                <strong style="color: <?php echo $producto['estado'] == 1 ? 'green' : 'red'; ?>">
                <?php echo $producto['estado'] == 1 ? 'Activo' : 'Dado de baja'; ?>
                </strong>
            </p>

            <form action="editar_producto.php" method="GET" style="display: inline;">
                <input type="hidden" name="id_producto" value="<?php echo $producto['id_Producto']; ?>">
                <button type="submit" class="agregar-producto">Editar</button>
            </form>

            <form action="cambiar_estado_producto.php" method="POST" style="display: inline;">
                <input type="hidden" name="id_producto" value="<?php echo $producto['id_Producto']; ?>">
                <input type="hidden" name="estado_actual" value="<?php echo $producto['estado']; ?>">

                <button type="submit" class="agregar-producto">
                <?php echo $producto['estado'] == 1 ? 'Dar de baja' : 'Reactivar'; ?>
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
    </div>

    <div style="margin-top:2rem;">
<?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
    <a href="?categoria=<?= urlencode($categoria) ?>&buscar=<?= urlencode($buscar) ?>&estado=<?= urlencode($estado) ?>&page=<?= $i ?>"
       style="margin-right:.5rem; <?= $i == $pagina ? 'font-weight:bold;' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>
</main>

</div>
<script src= ".main.js"></script>
</body>
</html>