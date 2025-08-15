<?php
session_start();
error_log("Sesión iniciada en dashboard_trabajador");

// Debugging
error_log("Contenido de \$_SESSION: " . print_r($_SESSION, true));

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['email']) || !isset($_SESSION['id_rol'])) {
    error_log("Usuario no autenticado, redirigiendo a login");
    // Redirigir al inicio de sesión si no está autenticado
    header('Location: ../assets/usuario/login_registro/loginregistro.php');
    exit();
}

// Verificar si el usuario tiene el rol adecuado (por ejemplo, rol 2 para trabajador)
if ($_SESSION['id_rol'] != 2) {
    error_log("Usuario no autorizado, redirigiendo a login");
    // Mostrar un mensaje de error y redirigir a la página de inicio de sesión
    echo "<script>
        alert('No tienes autorización para acceder a esta página.');
        window.location='../assets/usuario/login_registro/loginregistro.php';
    </script>";
    exit();
}

error_log("Acceso exitoso al dashboard_trabajador");
// Resto del código del dashboard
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