<?php
session_start();

$total = 0;
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $producto) {
        $precio = (float)str_replace('.', '', $producto['precio_prod']);
        $cantidad = intval($producto['cantidad']);
        $total += $precio * $cantidad;
    }
}

echo number_format($total, 0, ',', '.');