
<?php

session_start();
include './carritoconexion.php';

$id_compra = isset($_GET['id_compra']) ? intval($_GET['id_compra']) : 0;

// Si no hay ID en la URL, intenta obtenerlo de la sesión
if ($id_compra == 0 && isset($_SESSION['id_compra_actual'])) {
    $id_compra = $_SESSION['id_compra_actual'];
    // Limpia la variable de sesión después de usarla
    unset($_SESSION['id_compra_actual']);
}

// Obtener los detalles de la compra desde la base de datos
$sql = "SELECT u.nombre_u, u.correo_u, u.num_contacto_u, 
               e.tipo_entrega, e.departamento, e.municipio, e.tipo_via, e.numero_via_prefijo, 
               e.numero_via_generadora_prefijo, e.numero_placa, e.complemento_direccion, 
               e.notas_envio, d.total, mp.metodo_pago
        FROM detalle_carrito d
        JOIN envios e ON d.id_envio = e.id_envio
        JOIN usuarios u ON e.id_u = u.id_u
        JOIN metodo_pago mp ON d.id_metodo_pago = mp.id_metodo_pago
        WHERE d.id_compra = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_compra);
$stmt->execute();
$result = $stmt->get_result();

$compra = $result->fetch_assoc();

$productos = [];
if ($id_compra) {
    $sql_productos = "SELECT * FROM compras WHERE id_compra = ?";
    $stmt_productos = $conexion->prepare($sql_productos);
    $stmt_productos->bind_param("i", $id_compra);
    $stmt_productos->execute();
    $result_productos = $stmt_productos->get_result();
    while ($row = $result_productos->fetch_assoc()) {
        $productos[] = $row;
    }
} else {
    echo "No se encontró la información de la compra.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnología JP | Carrito</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="../../css/bootstrap/bootstrap.min.css">
    <!-- for swiper slider  -->
    <link rel="stylesheet" href="../../css/bootstrap/swiper-bundle.min.css">

    <!-- fancy box  -->
    <link rel="stylesheet" href="../../css/bootstrap/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="shortcut icon" href="../../images/img/Logo.png" type="image/x-icon">

</head>

<body class="body-fixed">
    <!-- start of header  -->
    <header class="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header-logo">
                        <a href="../../../index.php">
                            <div class="logo">
                                <img src="../../images/img/Logo.png" alt="logo">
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
                                <li><a href="../../../index.php">Inicio</a></li>
                                <li><a href="../productos.php">Nuestros productos</a></li>
                                <li><a href="../contactanos.php">Contactanos</a></li>
                            </ul>
                        </nav>
                        <div class="header-right">
                            <form action="#" class="header-search-form for-des">
                                <input type="search" class="form-input" placeholder="Buscar Productos...">
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>
                            <a href="../carrito/cart.php" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                            </a>
                            <a href="../login_registro/loginregistro.php" class="header-btn">
                                <i class="fas fa-user"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

 
    <div class="site-section section-1">
    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-5 mb-md-0">
                    <div class="container">
                        <h2>Confirmación de Pedido</h2><br>

                        <h4>Resumen de la Compra</h4>
                        <table border="1" cellpadding="20" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $producto): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($producto['nom_prod']); ?> x <?php echo $producto['cantidad']; ?></td>
                                        <td>$<?php echo number_format($producto['precio_prod'] * $producto['cantidad'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td><strong>Total del Pedido</strong></td>
                                    <td><strong>$<?php echo number_format($compra['total'], 0, ',', '.'); ?></strong></td>
                                </tr>
                            </tbody>
                        </table><br><br>

                        <h4>Información del Cliente</h4>
                        <table border="1" cellpadding="10" cellspacing="0">
                            <tbody>
                                <tr>
                                    <th>Nombre</th>
                                    <td><?php echo htmlspecialchars($compra['nombre_u']); ?></td>
                                </tr>
                                <tr>
                                    <th>Correo Electrónico</th>
                                    <td><?php echo htmlspecialchars($compra['correo_u']); ?></td>
                                </tr>
                                <tr>
                                    <th>Teléfono</th>
                                    <td><?php echo htmlspecialchars($compra['num_contacto_u']); ?></td>
                                </tr>
                                <tr>
                                    <th>Dirección</th>
                                    <td><?php echo htmlspecialchars($compra['tipo_via'] . ' ' . $compra['numero_via_prefijo'] . ' ' . $compra['numero_via_generadora_prefijo'] . ' ' . $compra['numero_placa'] . ' ' . $compra['complemento_direccion']); ?></td>
                                </tr>
                                <tr>
                                    <th>Ciudad</th>
                                    <td><?php echo htmlspecialchars($compra['municipio']); ?></td>
                                </tr>
                                <tr>
                                    <th>Departamento</th>
                                    <td><?php echo htmlspecialchars($compra['departamento']); ?></td>
                                </tr>
                                <tr>
                                    <th>Forma de Pago</th>
                                    <td><?php echo htmlspecialchars($compra['metodo_pago']); ?></td>
                                </tr>
                                <tr>
                                    <th>Tipo de Entrega</th>
                                    <td><?php echo htmlspecialchars($compra['tipo_entrega']); ?></td>
                                </tr>
                                <tr>
                                    <th>Notas de Envío</th>
                                    <td><?php echo htmlspecialchars($compra['notas_envio']); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <h2 class="h3 mb-3 text-black">QR para transferencias</h2>
                            <div class="p-3 p-lg-5 border">
                                <label for="c_code" class="text-black mb-3">Si tu pedido es un envío o vas a pagar por transferencia te dejamos el QR para que transfieras</label>
                                <div class="input-group w-75">
                                    <img src="../../images/img/dashboard_usuario/otras/qr.jpg" alt="" srcset="" style="height: 300px; width: 300px; margin: 30px 7px;">
                                </div>
                                <label for="c_code" class="text-black mb-3">Te pedimos que por favor envíes el comprobante de pago a este <a href="https://api.whatsapp.com/send?phone=573148502668&text=Quiero%20realizar%20un%20pago%20de%20este%20producto...">whatsapp</a> para confirmar tu compra al correo electrónico que introdujiste en el formulario. Si el comprobante no se envía, los administradores no tienen cómo enviarte la información del envío.</label>
                            </div>
                        </div>
                        
                    </div>
                    <center>
                    <div class="form-group">
                          <button class="btn btn-primary btn-lg py-3 btn-block" onclick="window.location='thankyou.php'">¡Confirmo mi compra!</button>
                        </div></center>
                </div>
            </div>
        </div>
    </div>
</div>

            <!-- footer starts  -->
            <footer class="site-footer" id="contact">
                <div class="top-footer section">
                    <div class="sec-wp">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="footer-info">
                                        <div class="footer-logo">
                                            <a href="../../../index.php">
                                                <img src="../../images/img/Logo.png" alt="" width="260px", height="200px">
                                            </a>
                                        </div>
                                        <p>Visita nuestras redes sociales!!!
                                        </p>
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
                                                <li>
                                                    <a href="../../../index.php">Inicio</a>
                                                </li>
                                                <li><a href="../productos.php">Productos</a></li>
                                                <li><a href="../contactanos.php">Contactanos</a></li>
                                                <li><a href="../carrito/cart.php" class="footer-active-menu">Carrito</a></li>
                                                <li><a href="../login_registro/loginregistro.php">Mi cuenta</a></li>
                                            </ul>
                                        </div>
                                        <div class="footer-menu">
                                            <h3 class="h3-title">Categorias</h3>
                                            <ul>
                                                <li>Celulares</li>
                                                <li>Tablets</li>
                                                <li> Smartwatchs</li>
                                                <li>Audio</li>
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
                        <button class="scrolltop"><i class="uil uil-angle-up"></i></button>
                    </div>
                </div>
            </footer>
        </div>
    </div>




 <script src="../../js/carrito/colombia-info.js"></script>
    <!-- jquery  -->
    <script src="../../js/jquery-3.5.1.min.js"></script>
    <!-- bootstrap -->
    <script src="../../js/bootstrap.min.js"></script>
    <script src="../../js/popper.min.js"></script>

    <!-- fontawesome  -->
    <script src="../../js/font-awesome.min.js"></script>

    <!-- swiper slider  -->
    <script src="../../js/swiper-bundle.min.js"></script>

    <!-- mixitup -- filter  -->
    <script src="../../js/jquery.mixitup.min.js"></script>

    <!-- fancy box  -->
    <script src="../../js/jquery.fancybox.min.js"></script>

    <!-- parallax  -->
    <script src="../../js/parallax.min.js"></script>

    <!-- gsap  -->
    <script src="../../js/gsap.min.js"></script>

    <!-- scroll trigger  -->
    <script src="../../js/ScrollTrigger.min.js"></script>
    <!-- scroll to plugin  -->
    <script src="../../js/ScrollToPlugin.min.js"></script>
    <!-- rellax  -->
    <!-- <script src="assets/js/rellax.min.js"></script> -->
    <!-- <script src="assets/js/rellax-custom.js"></script> -->
    <!-- smooth scroll  -->
    <script src="../../js/smooth-scroll.js"></script>
    <!-- custom js  -->
    <script src="../../js/main.js"></script>
</body>

</html>