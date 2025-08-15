<?php
session_start();

// Verifica si el usuario ya está autenticado
if (isset($_SESSION['usuario_id'])) {
    // Redirige al dashboard correspondiente según el rol del usuario
    switch ($_SESSION['id_rol']) {
        case 1:
            header('Location: ../../../dashboard_administrador/index.php');
            exit;
        case 2:
            header('Location: ../../../dashboard_trabajador/index.php');
            exit;
        default:
            header('Location: ../login_registro/loginregistro.php');
            exit;
    }
}

// Verifica si se ha enviado el formulario de inicio de sesión
if (isset($_POST['btn_ingresar'])) {
    // Conexión a la base de datos
    include "./conexion.php";

    // Verifica si se ha solicitado cerrar la sesión
    if (isset($_GET['cerrar_sesion'])) {
        // Libera todas las variables de sesión
        session_unset(); 
        // Destruye la sesión
        session_destroy(); 
        header('Location: ../login_registro/loginregistro.php');
        exit;
    }

    // Obtiene el email y la contraseña del formulario
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    // Encripta la contraseña usando SHA-512
    $encrip = hash('sha512', $pass);

    // Realiza una consulta a la base de datos para verificar las credenciales
    $consulta = mysqli_query($conexion, "SELECT * FROM usuarios WHERE correo_u = '$email' AND pass = '$encrip'") or die($conexion . "Error en el ingreso");

    // Si se encuentra un usuario con las credenciales proporcionadas
    if ($fila = mysqli_fetch_assoc($consulta)) {
        // Verifica si el estado del usuario es 'activo'
        if ($fila['estado'] == 'Activo') {
            // Guarda información del usuario en variables de sesión
            $_SESSION['usuario_id'] = $fila['id_u'];
            $_SESSION['email'] = $fila['correo_u'];
            $_SESSION['id_rol'] = $fila['id_rol'];

            // Redirige al usuario según su rol
            switch ($fila['id_rol']) {
                case 1:
                    // Redirige al dashboard de administrador
                    header('Location: ../../../dashboard_administrador/index.php');
                    exit;
                case 2:
                    // Redirige al dashboard de trabajador
                    header('Location: ../../../dashboard_trabajador/index.php');
                    exit;
                default:
                    // Muestra un mensaje de error si el rol no está autorizado
                    echo "<script>
                        alert('No tienes autorización para acceder. Contacta al administrador si tienes problemas para acceder.');
                        window.location='../login_registro/loginregistro.php';
                    </script>";
                    exit;
            }
        } else {
            // Muestra un mensaje si la cuenta está inactiva
            echo "<script>
                alert('Tu cuenta está inactiva. Por favor, notifica al administrador para que cambie tu estado.');
                window.location='../login_registro/loginregistro.php';
            </script>";
            exit;
        }
    } else {
        // Muestra un mensaje si las credenciales son incorrectas
        echo "<script>
            alert('Usuario y/o contraseña incorrectas o no te has registrado.');
            window.location='../login_registro/loginregistro.php';
        </script>";
        exit;
    }
}
?>
