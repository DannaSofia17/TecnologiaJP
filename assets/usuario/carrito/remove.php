<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$response = ['success' => false, 'message' => '', 'total' => 0];

if(isset($_POST['id'])) {
    $id = intval($_POST['id']); // Asegurar que el ID sea un entero
    if(isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
        $carrito = $_SESSION['carrito'];
        $found = false;
        foreach($carrito as $key => $item) {
            if($item['id_prod'] == $id) {
                unset($carrito[$key]);
                $found = true;
                break;
            }
        }
        if ($found) {
            $_SESSION['carrito'] = array_values($carrito);
            $response['success'] = true;
            $response['message'] = "Producto eliminado";
        } else {
            $response['message'] = "Producto no encontrado en el carrito";
        }
    } else {
        $response['message'] = "El carrito está vacío";
    }
} else {
    $response['message'] = "ID de producto no proporcionado";
}

// Calcular el nuevo total
$total = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $producto) {
        if (isset($producto['precio_prod'], $producto['cantidad'])) {
            $precio = str_replace('.', '', $producto['precio_prod']); // Remover puntos de miles
            $total += floatval($precio) * intval($producto['cantidad']);
        }
    }
}
$response['total'] = number_format($total, 0, ',', '.');

header('Content-Type: application/json');
echo json_encode($response);