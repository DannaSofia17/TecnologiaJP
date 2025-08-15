<?php
session_start();
include "../assets/usuario/login_registro/conexion.php"; // O la ruta correcta hacia tu archivo de conexión

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['email']) || !isset($_SESSION['id_rol'])) {
    // Redirigir al inicio de sesión si no está autenticado
    header('Location: ../login_registro/loginregistro.php');
    exit();
}

// Obtener el estado del usuario desde la base de datos
$user_id = $_SESSION['usuario_id'];
$result = mysqli_query($conexion, "SELECT estado FROM usuarios WHERE id_u = '$user_id'");
if ($row = mysqli_fetch_assoc($result)) {
    if ($row['estado'] != 'Activo') {
        // Mostrar un mensaje si la cuenta está inactiva
        echo "<script>
            alert('Tu cuenta está inactiva. Por favor, notifica al administrador para que cambie tu estado.');
            window.location='../assets/usuario/login_registro/loginregistro.php';
        </script>";
        exit();
    }
}

// Verificar el rol del usuario
if ($_SESSION['id_rol'] != 1) { // Por ejemplo, solo permitir rol 1 para administrador
    // Mostrar un mensaje de error y redirigir a la página de inicio de sesión
    echo "<script>
        alert('No tienes autorización para acceder a esta página.');
        window.location='../assets/usuario/login_registro/loginregistro.php';
    </script>";
    exit();
}
?>

<?php

    require_once "Config/Config.php";

    $ruta = !empty($_GET['url']) ? $_GET['url'] : "Home/inicio";
    $array = explode("/", $ruta);
    $controller = $array[0];
    $metodo = "inicio";
    $parametro = "";
    if (!empty($array[1])) {
        if (!empty($array[1] !="")){
            $metodo = $array[1];
        }
    }
    if (!empty($array[2])) {
        if (!empty($array[2] !="")){
            for ($i=2; $i < count($array) ; $i++) {
                $parametro .= $array[$i]. ",";
            }
            $parametro = trim($parametro, ",");
        }
    }

    require_once "Config/App/autoload.php";

    $dirControllers = "Controllers/".$controller.".php";
    if (file_exists($dirControllers)){
        require_once $dirControllers;
        $controller = new $controller();
        if (method_exists($controller, $metodo)){
            $controller->$metodo($parametro);
        }else {
            echo " No existe el metodo ";
        }
    }else{
        echo " No existe el controlador ";
    }

?>