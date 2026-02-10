<?php
include 'conexion.php';

$categoria = $_GET['categoria'] ?? ''; 
$buscar    = $_GET['buscar'] ?? '';

$pagina    = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$porPagina = 8;
$offset    = ($pagina - 1) * $porPagina;

$where = ["p.estado = 1"];

if ($categoria !== '') {
    $categoriaSeguro = $conn->real_escape_string($categoria);
    $where[] = "c.nombre = '$categoriaSeguro'";
}

if ($buscar !== '') {
    $buscarSeguro = $conn->real_escape_string($buscar);
    $where[] = "p.Nombre_p LIKE '%$buscarSeguro%'";
}

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$sqlTotal = "
SELECT COUNT(*) total
FROM producto p
JOIN categorias c ON p.id_categoria = c.id_categoria
$whereSQL
";
$resTotal = $conn->query($sqlTotal);
$totalProductos = $resTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalProductos / $porPagina);

$sql = "
SELECT p.*, c.nombre AS categoria
FROM producto p
JOIN categorias c ON p.id_categoria = c.id_categoria
$whereSQL
LIMIT $porPagina OFFSET $offset
";

$result = $conn->query($sql);
$productos = [];
if ($result->num_rows) while ($row = $result->fetch_assoc()) $productos[] = $row;

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="main1.css">
<title>Tienda</title>
</head>
<body>
<div class="wrapper">
<aside>
<header><h1 class="logo">Tecnología Villa Ana</h1></header>
<nav>
<ul class="menu">
<li><a href="?categoria=" class="button-menu">Todos</a></li>
<li><a href="?categoria=auricular" class="button-menu">Auriculares</a></li>
<li><a href="?categoria=monitor" class="button-menu">Monitores</a></li>
<li><a href="?categoria=teclado" class="button-menu">Teclados</a></li>
<li><a href="?categoria=mouse" class="button-menu">Mouses</a></li>
<li><a class="button-carrito" href="carrito.php"><i class="bi bi-cart-fill"></i> Carrito</a></li>
<li><a href="/LoginPHP/login.php" class="button-menu">
    Ingresar como Administrador
</a></li>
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
<h2 class="titulo-principal"><?= $categoria? strtoupper($categoria):'Todos los Productos' ?></h2>

<form method="GET" style="margin-bottom: 1.5rem;">
    <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoria) ?>">
    <input type="text" name="buscar"
           placeholder="Buscar producto..."
           value="<?= htmlspecialchars($buscar) ?>">
    <button type="submit">Buscar</button>
</form>

<div class="contenedor-productos">
<?php foreach($productos as $p): ?>
<div class="producto">
<div class="imagen-contenedor"><img class="imagen-producto" src="<?= $p['imagen_p'] ?>"/></div>
<div class="detalle-producto">
<h3 class="nombre-producto"><?= $p['Nombre_p'] ?></h3>
<p><?= $p['precio_p'] ?> $</p>
<a class="agregar-producto" href="carrito.php?agregar=<?= $p['id_Producto'] ?>&nombre=<?= urlencode($p['Nombre_p']) ?>&precio=<?= $p['precio_p'] ?>">Agregar</a>
<a class="agregar-producto" href="ver_producto.php?id=<?= $p['id_Producto'] ?>">Ver</a>
</div>
</div>
<?php endforeach; ?>
</div>

<div style="margin-top:2rem;">
<?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
    <a href="?categoria=<?= urlencode($categoria) ?>&buscar=<?= urlencode($buscar) ?>&page=<?= $i ?>"
       style="margin-right:.5rem; <?= $i == $pagina ? 'font-weight:bold;' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>

</main>
</div>
</body>
</html>