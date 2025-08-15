<?php 
include ("./carrito/carritoconexion.php");
if (isset($_GET['id_prod'])) {
    $resultado = $conexion->query("SELECT * FROM productos WHERE id_prod=" . $_GET['id_prod']) or die($conexion->error);
    if (mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
    } else {
        header('Location: ../../index.php');
        exit();
    }
} else {
    header('Location: ../../index.php');
    exit();
}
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
    <link rel="stylesheet" href="../css/producto.css">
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
                            <a href="javascript:void(0)" class="header-btn header-cart">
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
    <!-- fin del header -->
    <main>
        <div class="slide-container">
            <div class="slides">
                <img src="../images/img/<?php echo $fila['foto']; ?>" class="active">

            </div>
        </div>
        <script src="../js/producto/carrusel_producto.js"></script>

        <div class="container-info-product">
            <div class="container-title">
                <h6><?php echo $fila['nom_prod']; ?></h6>
            </div>
            <div class="container-price">
                <span class="precio" id="precioSpan">
                    <h3 id="precio"><?php echo $fila['precio_prod']; ?></h3>
                </span>
                <i class="fa-regular-fa-chevron-right"></i>
            </div>

            <div class="container-details-product">
                <div class="form-group">
                    <div class="container-title">
                        <h6><?php echo $fila['color']; ?></h6>
                    </div>
                </div>
            </div>
            <div class="container-add-cart">
                
                <a href="./carrito/cart.php?id_prod=<?php echo $fila['id_prod']; ?>" class="btn-add-to-cart" onclick="carro()" id="carro">
                    <i class="fa-solid fa-plus"></i>
                    Agregar al carrito
                </a>
            </div>

            <div class="container-description">
                <div class="title-description">
                    <h4>Descripción</h4>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="text-description">
                    <p><?php echo $fila['descripcion']; ?></p>
                </div>
            </div>
        </div>
        <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
        <script src="../js/producto/producto.js"></script>
    </main>
    
            <!-- footer starts  -->
            <footer class="site-footer" id="contact">
                <div class="top-footer section">
                    <div class="sec-wp">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="footer-info">
                                        <div class="footer-logo">
                                            <a href="index.php">
                                                <img src="./../images/img/Logo.png" alt="" width="260px", height="200px">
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
                                                    <a href="../../index.php" >Inicio</a>
                                                </li>
                                                <li><a href="./productos.php" class="footer-active-menu">Productos</a></li>
                                                <li><a href="./contactanos.php">Contactanos</a></li>
                                                <li><a href="./carrito/cart.php">Carrito</a></li>
                                                <li><a href="./login_registro/loginregistro.php">Mi cuenta</a></li>
                                            </ul>
                                        </div>
                                        <div class="footer-menu">
                                            <h3 class="h3-title">Categorias</h3>
                                            <ul>
                                                <li>Celulares</li>
                                                <li>Tablets</li>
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
                                    <p>Copyright &copy; 2024 <span class="name">MANBS </span>Todo  Rights Reserved. V19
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
