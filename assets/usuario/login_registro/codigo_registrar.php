<?php
if (isset($_POST['btn_registrar'])) { // El usuario debió apretar el botón

include './conexion.php'; // Conexión a la base de datos

$pass = $_POST['pass']; // Variables desde el formulario
$Cpass = $_POST['Cpass'];

if ($pass == $Cpass) { // Verificar si las contraseñas coinciden
    $nombre = $_POST['nombre'];
    $numero = $_POST['numero'];
    $email = $_POST['email'];
    $pass = hash('sha512', $pass); // Encriptar la contraseña
    $id_rol = 3;

    // Verificar si el correo ya existe en la base de datos
    $verificar_correo = mysqli_query($conexion, "SELECT * FROM usuarios WHERE correo_u='$email'");

    if (mysqli_num_rows($verificar_correo) > 0) {
        echo '
        <script>
            alert("Este correo ya tiene una cuenta, inicia sesión o intenta con otro correo");
            window.location = "./loginregistro.php";
        </script>';
        exit();
    }

    // Preparar la consulta para insertar los datos del usuario
    $registrar = "INSERT INTO usuarios (nombre_u, correo_u, num_contacto_u, estado, fecha_u, id_rol, pass, tipo_documento, num_doc)
                  VALUES (?, ?, ?, 'Activo', NOW(), ?, ?, NULL, NULL)";

    $stmt = $conexion->prepare($registrar);
    if (!$stmt) {
        die('Error en la preparación de la consulta: ' . $conexion->error);
    }

    // Bindear los parámetros a la consulta
    $stmt->bind_param("sssis", $nombre, $email, $numero, $id_rol, $pass);

    // Ejecutar la consulta
    $ejecutar = $stmt->execute();

    // Verificar si la consulta se ejecutó correctamente
    if ($ejecutar) {
        echo '
        <script>
            alert("Te registraste exitosamente, por favor inicia sesión");
            window.location = "./loginregistro.php";
        </script>';
    } else {
        echo "Error al registrar el usuario: " . $conexion->error;
    }

    // Cerrar la consulta preparada
    $stmt->close();
} else {
    echo '<script>
        alert("Las contraseñas no coinciden");
        window.location = "./loginregistro.php";
    </script>';
}
}

?>