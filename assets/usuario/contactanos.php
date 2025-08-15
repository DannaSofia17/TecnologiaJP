<?php
// Importa las clases necesarias de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP; 

// Habilitar la visualización de errores para depuración
error_reporting(E_ALL); // Configura PHP para reportar todos los tipos de errores
ini_set('display_errors', 1); // Muestra los errores en la pantalla

// Función para registrar mensajes de depuración(para mostrar detalladamente cuales son los errores)
function debug_log($message) {
    // Registra el mensaje de depuración en el archivo 'debug.log' con una marca de tiempo
    error_log(date('[Y-m-d H:i:s] ') . $message . "\n", 3, 'debug.log');
}

debug_log("Script iniciado"); // Registra que el script ha comenzado

// Verificar si los archivos de PHPMailer existen
$files_to_check = [
    '../Libraries/PHPMailer/src/Exception.php',
    '../Libraries/PHPMailer/src/PHPMailer.php',
    '../Libraries/PHPMailer/src/SMTP.php'  
];

foreach ($files_to_check as $file) {
    // Si alguno de los archivos no existe, se registra el error y se detiene la ejecución del script
    if (!file_exists($file)) {
        debug_log("Error: El archivo $file no existe");
        die("Error: No se pudo cargar PHPMailer. Por favor, contacte al administrador.");
    }
}

// Incluye los archivos de PHPMailer
require '../Libraries/PHPMailer/src/Exception.php';
require '../Libraries/PHPMailer/src/PHPMailer.php';
require '../Libraries/PHPMailer/src/SMTP.php';  

debug_log("Archivos de PHPMailer cargados correctamente"); // Registra que los archivos se han cargado exitosamente

// Verifica si el formulario ha sido enviado mediante el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    debug_log("Formulario enviado"); // Registra que el formulario ha sido enviado

    // Recoge los datos del formulario
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['affair'];
    $message = $_POST['message'];

    debug_log("Datos del formulario: " . print_r($_POST, true)); // Registra los datos del formulario

    // Crea una nueva instancia de PHPMailer con soporte para excepciones
    $mail = new PHPMailer(true);  

    try {
        // Configuración del servidor de correo
        $mail->isSMTP(); // Indica que se utilizará el protocolo SMTP
        $mail->Host = 'smtp.gmail.com'; // Servidor SMTP de Gmail
        $mail->SMTPAuth = true; // Habilita la autenticación SMTP
        $mail->Username = 'tecnologiajp26@gmail.com';  // Nombre de usuario para autenticación SMTP
        $mail->Password = 'aejj jgjp dqmt pydx';   // Contraseña de la aplicación de Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Habilita la encriptación TLS
        $mail->Port = 587; // Puerto del servidor SMTP

        // Configuración del correo
        $mail->setFrom('tecnologiajp26@gmail.com', 'TECNOLOGIA JP'); // Establece el remitente
        $mail->addAddress('tecnologiajp26@gmail.com');  // Establece el destinatario
        $mail->Subject = 'Nuevo mensaje de contacto de ' . $fullname; // Asunto del correo
        $mail->Body = "
    <html>
    <head>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Fuente del texto */
                color: #333; /* Color del texto */
                background-color: #e0e0e0; /* Color de fondo */
                margin: 0; /* Margen del cuerpo */
                padding: 0; /* Relleno del cuerpo */
            }
            .container {
                width: 90%; /* Ancho del contenedor */
                max-width: 600px; /* Ancho máximo del contenedor */
                margin: 30px auto; /* Margen superior/inferior y centrado horizontal */
                padding: 20px; /* Relleno del contenedor */
                border: 1px solid #ddd; /* Borde del contenedor */
                border-radius: 15px; /* Bordes redondeados */
                background-color: #ffffff; /* Color de fondo del contenedor */
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Sombra del contenedor */
            }
            h1 {
                color: #0056b3; /* Color del título */
                font-size: 24px; /* Tamaño de fuente del título */
                border-bottom: 2px solid #0056b3; /* Línea inferior del título */
                padding-bottom: 10px; /* Relleno inferior del título */
                margin-bottom: 20px; /* Margen inferior del título */
            }
            p {
                line-height: 1.6; /* Altura de línea del texto */
                font-size: 16px; /* Tamaño de fuente del texto */
            }
            .footer {
                margin-top: 20px; /* Margen superior del pie de página */
                font-size: 0.9em; /* Tamaño de fuente del pie de página */
                color: #666; /* Color del texto del pie de página */
                border-top: 1px solid #ddd; /* Línea superior del pie de página */
                padding-top: 10px; /* Relleno superior del pie de página */
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Nuevo mensaje de contacto $fullname</h1>
            <p><strong>Nombre:</strong> $fullname</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Teléfono:</strong> $phone</p>
            <p><strong>Ciudad:</strong> $city</p>
            <p><strong>Mensaje:</strong> $message</p>
            <div class='footer'>
                <p>Este mensaje ha sido enviado desde el formulario de contacto del sitio web Tecnología JP.</p>
            </div>
        </div>
    </body>
    </html>
";
        $mail->isHTML(true); // Indica que el cuerpo del correo es HTML

        debug_log("Intentando enviar el correo"); // Registra que se está intentando enviar el correo
        if ($mail->send()) {
            debug_log("Correo enviado con éxito"); // Registra que el correo se envió con éxito
            echo "<script>alert('Mensaje enviado con éxito.'); window.location.href='contactanos.php';</script>"; // Muestra una alerta y redirige al usuario
        } else {
            debug_log("Error al enviar el correo: " . $mail->ErrorInfo); // Registra el error si el correo no se envía
            echo "<script>alert('No se pudo enviar el mensaje. Por favor, inténtelo de nuevo más tarde.'); window.location.href='contactanos.php';</script>"; // Muestra una alerta y redirige al usuario
        }
    } catch (Exception $e) {
        debug_log("Excepción capturada: " . $e->getMessage()); // Registra el mensaje de la excepción
        echo "Error al procesar la solicitud: " . $e->getMessage(); // Muestra el mensaje de error
        // echo "<script>alert('Error al procesar la solicitud. Por favor, inténtelo de nuevo más tarde.'); window.location.href='contactanos.php';</script>"; // (Comentado) Muestra una alerta y redirige al usuario
    }
} else {
    debug_log("Acceso directo al script sin envío de formulario"); // Registra que el script se accedió sin envío de formulario
}

debug_log("Script finalizado"); // Registra que el script ha finalizado
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnología JP</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="../../assets/css/bootstrap/bootstrap.min.css">
    <!-- for swiper slider  -->
    <link rel="stylesheet" href="../../assets/css/bootstrap/swiper-bundle.min.css">
    <!-- fancy box  -->
    <link rel="stylesheet" href="../../assets/css/bootstrap/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="../css/contactos.css">
    <link rel="shortcut icon" href="../../Logo.png" type="image/x-icon">
</head>

<body class="body-fixed">
    <!-- start of header  -->
    <header class="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header-logo">
                        <a href="../../index.php">
                            <div class="logo">
                                <img src="../../Logo.png" alt="logo">
                                <h4>TecnologíaJP</h4>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-10">
                    <div class="main-navigation">
                        <button class="menu-toggle"><span></span><span></span></button>
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="../../index.php">Inicio</a></li>
                                <li><a href="./productos.php">Nuestros productos</a></li>
                                <li><a href="./contactanos.php">Contactanos</a></li>
                            </ul>
                        </nav>

                        <div class="header-right">
                            <form action="#" class="header-search-form for-des">
                                <input type="search" class="form-input" placeholder="Buscar Productos...">
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>
                            <a href="./carrito/cart.php" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <!--<span class="cart-number">3</span>-->
                            </a>
                            <a href="./login_registro/loginregistro.php" class="header-btn">
                                <i class="fas fa-user"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="content">

<div class="contact-wrapper animated bounceInUp section-1">
<div class="contact-form">
    <h3>Contactanos</h3>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <p>
            <label>Nombre Completo</label>
            <input type="text" name="fullname" required>
        </p>
        <p>
            <label>Correo Electronico</label>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Numero de contacto</label>
            <input type="tel" name="phone" required>
        </p>
        <p>
            <label>Ciudad</label>
            <input type="text" name="affair" required>
        </p>
        <p class="block">
           <label>Mensaje</label> 
            <textarea name="message" rows="3" required></textarea>
        </p>
        <p class="block">
            <button type="submit">
                Enviar >
            </button>
        </p>
    </form>
</div>
    <div class="contact-info">
        <h4>Más Información</h4>
        <ul>
            <li><i class="fas fa-map-marker-alt"></i> San Andresito principal - Local 114 Medellin - Colombia</li>
            <li><i class="fas fa-phone"></i> +57 3148502668</li>
            <li><i class="fas fa-envelope-open-text"></i> Tecnologiajp26@gmail.com</li>
        </ul>
        <p>Somos una empresa experta en recibir tus mensajes y responderlos lo antes posible</p>
        <p>tecnologiasjp.com</p>
    </div>
</div>

</div>
    <footer class="site-footer " id="contact">
        <div class="top-footer section">
            <div class="sec-wp">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="footer-info">
                                <div class="footer-logo">
                                    <a href="../../index.php">
                                        <img src="../../Logo.png" alt="Logo" width="260px" height="200px">
                                    </a>
                                </div>
                                <p>Visita nuestras redes sociales!!!</p>
                                <div class="social-icon">
                                    <ul>
                                        <li>
                                            <a href="https://www.facebook.com/mario.jp.37?mibextid=ZbWKwL">
                                                <i class="uil uil-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://instagram.com/tecnologia_jp2?igshid=NTc4MTIwNjQ2YQ==">
                                                <i class="uil uil-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://api.whatsapp.com/send?phone=573148502668&text=Quiero%20mas%20informaci%C3%B3n%20sobre%20este%20producto...">
                                                <i class="uil uil-whatsapp"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="footer-flex-box">
                                <div class="footer-table-info">
                                    <h3 class="h3-title">Horarios</h3>
                                    <ul>
                                        <li><i class="uil uil-clock"></i> Lunes - Sábado : 9 am - 7 pm</li>
                                        <li><i class="uil uil-clock"></i> Domingo : cerrado con excepción en fechas especiales</li>
                                    </ul>
                                </div>
                                <div class="footer-menu food-nav-menu">
                                    <h3 class="h3-title">Links</h3>
                                    <ul class="column-2">
                                        <li><a href="../../index.php">Inicio</a></li>
                                        <li><a href="./productos.php">Productos</a></li>
                                        <li><a href="./contactanos.php" class="footer-active-menu">Contactanos</a></li>
                                        <li><a href="./carrito/cart.php">Carrito</a></li>
                                        <li><a href="./login_registro/loginregistro.php">Mi cuenta</a></li>
                                    </ul>
                                </div>
                                <div class="footer-menu">
                                    <h3 class="h3-title">Categorias</h3>
                                    <ul>
                                        <li> Celulares</li>
                                        <li> Tablets</li>
                                        <li>Smartwatchs</li>
                                        <li> Audio</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="copyright-text">
                            <p>Copyright &copy; 2024 <span class="name">MANBS </span>All Rights Reserved. V19
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>



        </div>
    </div>






    <!-- jquery  -->
    <script src="../../assets/js/jquery-3.5.1.min.js"></script>
    <!-- bootstrap -->
    <script src="../../assets/js/bootstrap.min.js"></script>
    <script src="../../assets/js/popper.min.js"></script>

    <!-- fontawesome  -->
    <script src="../../assets/js/font-awesome.min.js"></script>

    <!-- swiper slider  -->
    <script src="../../assets/js/swiper-bundle.min.js"></script>

    <!-- mixitup -- filter  -->
    <script src="../../assets/js/jquery.mixitup.min.js"></script>

    <!-- fancy box  -->
    <script src="../../assets/js/jquery.fancybox.min.js"></script>

    <!-- parallax  -->
    <script src="../../assets/js/parallax.min.js"></script>

    <!-- gsap  -->
    <script src="../../assets/js/gsap.min.js"></script>

    <!-- scroll trigger  -->
    <script src="../../assets/js/ScrollTrigger.min.js"></script>
    <!-- scroll to plugin  -->
    <script src="../../assets/js/ScrollToPlugin.min.js"></script>
    <!-- rellax  -->
    <!-- <script src="assets/js/rellax.min.js"></script> -->
    <!-- <script src="assets/js/rellax-custom.js"></script> -->
    <!-- smooth scroll  -->
    <script src="../../assets/js/smooth-scroll.js"></script>
    <!-- custom js  -->
    <script src="../../assets/js/main.js"></script>

</body>

</html>