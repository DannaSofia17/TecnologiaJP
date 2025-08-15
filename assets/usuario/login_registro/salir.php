<?php
session_start();
session_destroy(); // Destruye la sesión cuando el usuario cierra sesión
header("Location: ../login_registro/loginregistro.php"); // Redirige al login
exit();
?>
