<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnología JP</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="assets/css/bootstrap/bootstrap.min.css">
    <!-- for swiper slider  -->
    <link rel="stylesheet" href="assets/css/bootstrap/swiper-bundle.min.css">

    <!-- fancy box  -->
    <link rel="stylesheet" href="assets/css/bootstrap/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="shortcut icon" href="assets/images/img/Logo.png" type="image/x-icon">

</head>

<?php  include('assets/layouts/header.php'); ?> <!-- header ends  -->

    <div id="viewport">
        <div id="js-scroll-content">
            <section class="book-table section-1 bg-light">
                <div class="sec-wp">
                    <div class="container">
                        <div class="row" id="gallery">
                            <div class="col-lg-18  m-auto">
                                <div class="book-table-img-slider" id="icon">
                                    <div class="swiper-wrapper">
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-1.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-1.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-2.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-2.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-3.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-3.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-4.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-4.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-1.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-1.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-2.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-2.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-3.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-3.png)"></a>
                                        <a href="assets/images/img/dashboard_usuario/slider/banner-4.png" data-fancybox="table-slider"
                                            class="book-table-img back-img swiper-slide"
                                            style="background-image: url(assets/images/img/dashboard_usuario/slider/banner-4.png)"></a>
                                    </div>

                                    <div class="swiper-button-wp">
                                        <div class="swiper-button-prev swiper-button">
                                            <i class="uil uil-angle-left"></i>
                                        </div>
                                        <div class="swiper-button-next swiper-button">
                                            <i class="uil uil-angle-right"></i>
                                        </div>
                                    </div>
                                    <div class="swiper-pagination"></div>

                                    
                                </div>

                                <div class="col-lg-12">
                                  <br><br>
                                <div class="sec-title text-center mb-5">
                                    <p class="sec-sub-title mb-3">¡Ordena Ahora!</p>
                                    <h2 class="h2-title">Entrega a domicilio o recoge en tienda física</h2>
                                </div>
                            </div>
                                 <div class="book-table-info">
                            <div class="row align-items-center">
                                <div class="col-lg-4">
                                    <div class="table-title text-center">
                                        <h3>Lunes a Sabado</h3>
                                        <p>9:00 am - 7:00 pm</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="call-now text-center">
                                        <i class="uil uil-phone"></i>
                                        <a href="tel:+57 3148502668">+57 3148502668
</a>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="table-title text-center">
                                        <h3>San Andresito principal - Local 114</h3>
                                        <p>Medellin - Colombia</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>


                    </div>
                </div>

            </section>

            <section class="productos section bg-light repeat-img" id="menu">
    <div class="sec-wp">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">Nuestros Productos Más Destacados</p>
                    </div>
                </div>
            </div>

            <div class="menu-tab-wp">
                <div class="row">
                    <?php 
                    include ('assets/usuario/carrito/carritoconexion.php');
                    // Modificación: Limitar los resultados a los últimos 6 productos
                    $resultado = $conexion -> query("SELECT * FROM productos WHERE estado = 'disponible' ORDER BY id_prod DESC LIMIT 6") or die ($conexion -> error);

                    while ($fila = mysqli_fetch_array($resultado)) {
                    ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="menu-list-row">
                            <div class="row g-xxl-5 bydefault_show" id="menu-dish">
                                <div class="col-lg-12 dish-box-wp celular" data-cat="celular">
                                <a href="assets/usuario/producto.php?id_prod=<?php echo $fila['id_prod']; ?>">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/img/<?php echo $fila['foto']; ?>" alt="">
                                        </div>                                        
                                        <div class="dish-title">
                                            <h3 class="h3-title"><?php echo $fila['nom_prod']; ?></h3>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li>
                                                    <p>Color</p>
                                                    <b><?php echo $fila['color']; ?></b>
                                                </li>
                                                <li>
                                                    <p>Marca</p>
                                                    <b><?php echo $fila['marca_prod']; ?></b>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>$<?php echo $fila['precio_prod']; ?></b>
                                                </li>
                                                <li>
                                                <a href="assets/usuario/carrito/cart.php?id_prod=<?php echo $fila['id_prod']; ?>" class="btn-add-to-cart" onclick="carro()" id="carro">
                                                    <button class="dish-add-btn">
                                                        <i class="uil uil-plus"></i>
                                                </a>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>



            <section class="faq-sec section-repeat-img" >
                <div class="sec-wp">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="sec-title text-center mb-5">
                                    <h2 class="h2-title">Preguntas Frecuentes</h2>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="faq-row">
                            <div class="faq-box">
                                <h4 class="h4-title">¿Como realizar una compra?</h4>
                                <p>Puedes agredar productos al carrito de compras, confirmar los productos, llenar el formulario para programar tu envio o programar la recogida en punto fisico</p>
                            </div>
                            <div class="faq-box">
                                <h4 class="h4-title">¿Como cambiar un producto que me salio imperfecto?</h4>
                                <p>Puedes contactarte por medio de nuestra línea de Whatsapp o por medio del formulario del apartado de <a href="./assets/usuario/contactanos.php">Contactanos</a>, te contestaremos lo mas pronto posible para programar el envio para la revision de los articulos  </p>
                            </div>
                            <div class="faq-box">
                                <h4 class="h4-title">¿En que horarios puedo realizar mis compras?</h4>
                                <p>Puedes relizar tus compras por el sitio web las 24/7, el envio se te agendará en el horario laboral que se maneja en el punto fisico (Lunes - Sábado : 9 Am - 7 Pm, Domingo : Cerrado Con Excepción En Fechas Especiales), es decir, si realizas una compra el domingo se te agendará el lunes y se te enviará la información del envio lo mas pronto posible</p>
                            </div>
                           
                        </div>

                    </div>
                </div>

            </section>

            <?php  include('assets/layouts/footer.php'); ?> <!-- header ends  -->



    <!-- jquery  -->
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <!-- bootstrap -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/popper.min.js"></script>

    <!-- fontawesome  -->
    <script src="assets/js/font-awesome.min.js"></script>

    <!-- swiper slider  -->
    <script src="assets/js/swiper-bundle.min.js"></script>

    <!-- mixitup -- filter  -->
    <script src="assets/js/jquery.mixitup.min.js"></script>

    <!-- fancy box  -->
    <script src="assets/js/jquery.fancybox.min.js"></script>

    <!-- parallax  -->
    <script src="assets/js/parallax.min.js"></script>

    <!-- gsap  -->
    <script src="assets/js/gsap.min.js"></script>

    <!-- scroll trigger  -->
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <!-- scroll to plugin  -->
    <script src="assets/js/ScrollToPlugin.min.js"></script>
    <!-- rellax  -->
    <!-- <script src="assets/js/rellax.min.js"></script> -->
    <!-- <script src="assets/js/rellax-custom.js"></script> -->
    <!-- smooth scroll  -->
    <script src="assets/js/smooth-scroll.js"></script>
    <!-- custom js  -->
    <script src="assets/js/main.js"></script>
</body>

</html>