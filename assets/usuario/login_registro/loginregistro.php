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
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnología JP</title>
    <!-- for icons  -->
    <a href=""></a>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="../../css/bootstrap/bootstrap.min.css">
    <!-- for swiper slider  -->
    <link rel="stylesheet" href="../../css/bootstrap/swiper-bundle.min.css">
    <link rel="shortcut icon" href="../../images/img/Logo.png" type="image/x-icon">

    <!-- fancy box  -->
    <link rel="stylesheet" href="../../css/bootstrap/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="../../css/lr.css">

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
                                <li><a href="../../usuario/productos.php">Nuestros productos</a></li>
                                <li><a href="../../usuario/contactanos.php">Contactanos</a></li>
                            </ul>

                            
                        </nav>



                        <div class="header-right">
                            <form action="#" class="header-search-form for-des" style="  max-width: 200px;">
                                <input type="search" class="form-input" placeholder="Buscar Productos...">
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>
                            <a href="../carrito/cart.php" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <!--<span class="cart-number">3</span>-->
                            </a>
                            <a href="./loginregistro.php" class="header-btn">
                                <i class="fas fa-user"></i>
                                </a>
                            </a>
                        </div>



                    </div>
                </div>




            </div>
        </div>
    </header>
    <!-- header ends  -->
    <div id="viewport">
        <div id="js-scroll-content">
            <section class="section-1">

            <main>
      <div class="box-lr">
        <div class="inner-box-lr">
          <div class="forms-wrap-lr">
            <form action="./codigo_ingresar.php"method="POST" name="form" autocomplete="off" class="sign-in-form ">
              <div class="logo-lr">
                <img src="./../../images/img/logo.png" alt="tecnologiajp" />
                <h4>Tecnologia JP</h4>
              </div>

              <div class="heading-lr">
                <h2>Ya haces parte de nuestro equipo?</h2>
                <h6>Si haces parte de nuestro equipo, y no tienes acceso aún, ¡Registrarte!, te daremos acceso lo mas pronto</h6><br>
                <a href="#" class="toggle">Registrarme</a>
              </div>

              <div class="actual-form">
                <div class="input-wrap-lr">
                  <input
                    type="email"
                    minlength="11"
                    name="email"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Correo electronico</label>
                </div>

                <div class="input-wrap-lr">
                  <input
                    type="password"
                    minlength="4"
                    class="input-field"
                    name="pass"
                    autocomplete="off"
                    required
                  />
                  <label>Contraseña</label>
                </div>

                <input type="submit" value="Sign In" class="sign-btn" name="btn_ingresar" />

                <p class="text">
                  <a href="./recuperar_c.php">Olvidaste tu contraseña?</a>
                </p>
              </div>
            </form>

            <form action="./codigo_registrar.php" autocomplete="off" method="POST" name="form" class="sign-up-form">
              <div class="logo-lr">
                <img src="./../../images/img/logo.png" alt="tecnologiajp" />
                <h4>Tecnología JP</h4>
              </div>

              <div class="heading-lr">
                <h2>¿Primera vez? Registrate</h2>
                <h6>Si ya habias realizado el registro por este sitio web, Inicia sesión</h6><br>
                <a href="#" class="toggle">Iniciar Sesión</a>
              </div>

              <div class="actual-form">
                <div class="input-wrap-lr">
                  <input
                    type="text"
                    minlength="4"
                    name="nombre"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Nombre</label>
                </div>

                <div class="input-wrap-lr">
                  <input
                    type="email"
                    minlength="11"
                    name="email"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Correo Electrónico</label>
                </div>

                <div class="input-wrap-lr">
                  <input
                    type="number"
                    minlength="9"
                    name="numero"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Número de contacto</label>
                </div>

                <div class="input-wrap-lr">
                  <input
                    type="password"
                    minlength="4"
                    name="pass"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Contraseña</label>
                </div>

                <div class="input-wrap-lr">
                  <input
                    type="password"
                    minlength="4"
                    name="Cpass"
                    class="input-field"
                    autocomplete="off"
                    required
                  />
                  <label>Confirmar Contraseña</label>
                </div>
                
                <input type="submit" value="Registrarme" class="sign-btn" name="btn_registrar"/>
              </div>
            </form>
          </div>

          <div class="carousel">
          <div class="images-wrapper">
              <img src="./../../images/img/dashboard_usuario/otras/1.png" class="image img-1 show" alt="Imagen 1" />
              <img src="./../../images/img/dashboard_usuario/otras/2.png" class="image img-2" alt="Imagen 2" />
              <img src="./../../images/img/dashboard_usuario/otras/log.svg" class="image img-3" alt="Imagen 3" />
          </div>


            <div class="text-slider">
              <div class="text-wrap">
                <div class="text-group">
                  <h2>Tu mejor opción en tecnología</h2>
                  <h2>Los mejores precios a tu alcance</h2>
                  <h2>Consigue los mejores accesorios aquí</h2>
                </div>
              </div>

              <div class="bullets">
                <span class="active" data-value="1"></span>
                <span data-value="2"></span>
                <span data-value="3"></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>




            </section>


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
                                                <li><a href="../carrito/cart.php" >Carrito</a></li>
                                                <li><a href="../login_registro/loginregistro.php" class="footer-active-menu">Mi cuenta</a></li>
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



    <script src="../../js/login_registro.js"></script>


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