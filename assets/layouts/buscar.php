<?php
// Conexión a la base de datos (ajusta los detalles según tu configuración)
$conexion = mysqli_connect("localhost", "root", "", "tjp");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener el término de búsqueda
$busqueda = isset($_GET['q']) ? mysqli_real_escape_string($conexion, $_GET['q']) : '';

// Realizar la búsqueda en la base de datos
$query = "SELECT * FROM productos WHERE nombre LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%'";
$resultado = mysqli_query($conexion, $query);

// Mostrar los resultados
if (mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<h3>" . $fila['nom_prod'] . "</h3>";
        // Agrega más detalles del producto según tu estructura de base de datos
    }
} else {
    echo "No se encontraron resultados para '$busqueda'";
}

mysqli_close($conexion);
?>