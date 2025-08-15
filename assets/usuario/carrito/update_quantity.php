<?php
session_start();

if (isset($_POST['id']) && isset($_POST['quantity'])) {
    $id = intval($_POST['id']);
    $quantity = intval($_POST['quantity']);

    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as &$product) {
            if ($product['id_prod'] == $id) {
                $product['cantidad'] = $quantity;
                break;
            }
        }
    }
    echo "Cantidad actualizada";
} else {
    echo "Error: Datos incompletos";
}