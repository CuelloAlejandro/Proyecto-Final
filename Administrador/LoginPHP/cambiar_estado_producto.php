<?php
session_start();
include('conexion.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_POST['id_producto']);
$estado_actual = intval($_POST['estado_actual']);

$nuevo_estado = ($estado_actual == 1) ? 0 : 1;

$sql = "UPDATE producto SET estado = $nuevo_estado WHERE id_Producto = $id";
$conexion->query($sql);

header("Location: admin2.php");
exit;