<?php
session_start();
include './carritoconexion.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

if (isset($_GET['id_prod'])) {
    $id_prod = intval($_GET['id_prod']);

    // Verificar si el producto ya está en el carrito
    $encontrado = false;
    foreach ($_SESSION['carrito'] as $key => $producto) {
        if (isset($producto['id_prod']) && $producto['id_prod'] == $id_prod) {
            $encontrado = true;
            break;
        }
    }

    // Si no se ha encontrado, lo agregamos al carrito
    if (!$encontrado) {
        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id_prod = ?");
        $stmt->bind_param("i", $id_prod);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $nom_prod = $fila['nom_prod'];
            $precio_prod = floatval(str_replace('.', '', $fila['precio_prod']));
            $foto = $fila['foto'];

            $arreglo = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : array();
            $arreglo[] = array(
                'id_prod' => $id_prod,
                'nom_prod' => $nom_prod,
                'precio_prod' => $precio_prod,
                'foto' => $foto,
                'cantidad' => 1
            );

            $_SESSION['carrito'] = $arreglo;
        }
    }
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
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="site-blocks-table">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="product-thumbnail">Imagen</th>
                                <th class="product-name">Producto</th>
                                <th class="product-price">Precio</th>
                                <th class="product-quantity">Cantidad</th>
                                <th class="product-total">Total</th>
                                <th class="product-remove">Remover</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $total = 0;
                        if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
                            foreach ($_SESSION['carrito'] as $producto) {
                                $precio = floatval(str_replace('.', '', $producto['precio_prod']));
                                $cantidad = intval($producto['cantidad']);
                                $subtotal = $precio * $cantidad;
                                $total += $subtotal;
                        ?>
                            <tr id="producto-<?php echo $producto['id_prod']; ?>">
                                <td class="product-thumbnail">
                                    <img src="../../images/img/<?php echo htmlspecialchars($producto['foto']); ?>" alt="Image" class="img-fluid" width="100px" height="100px">
                                </td>
                                <td class="product-name">
                                    <h2 class="h5 text-black"><?php echo htmlspecialchars($producto['nom_prod']); ?></h2>
                                </td>
                                <td>$<?php echo number_format($precio, 0, ',', '.'); ?></td>
                                <td>
                                    <div class="input-group mb-3" style="max-width: 120px;">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-primary js-btn-minus" type="button">&minus;</button>
                                        </div>
                                        <input type="text" class="form-control text-center" value="<?php echo $cantidad; ?>" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary js-btn-plus" type="button">&plus;</button>
                                        </div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm remove-item" data-id="<?php echo $producto['id_prod']; ?>">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6'>No hay productos en el carrito</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="row mb-5">
                
                    <div class="col-md-6">
                        <a href="../productos.php">
                        <button class="btn btn-outline-primary btn-sm btn-block">Continuar comprando</button></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pl-5">
                <div class="row justify-content-end">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-12 text-right border-bottom mb-5">
                                <h3 class="text-black h4 text-uppercase">Total del Carrito</h3>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <span class="text-black">Subtotal</span>
                            </div>
                            <div class="col-md-6 text-right">
                                <strong class="text-black cart-subtotal">$<?php echo number_format($total, 0, ',', '.'); ?></strong>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <span class="text-black">Total</span>
                            </div>
                            <div class="col-md-6 text-right">
                                <strong class="text-black cart-total">$<?php echo number_format($total, 0, ',', '.'); ?></strong>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <button class="btn btn-primary btn-lg py-3 btn-block" onclick="window.location='./checkout.php'">Registrar el pedido</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
$(document).ready(function() {
    // Función para formatear números
    function formatNumber(num) {
        return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
    }

    // Función para parsear números formateados
    function parseFormattedNumber(str) {
        return parseInt(str.replace(/\./g, ''), 10);
    }

    // Función para actualizar el total del carrito
    function updateCartTotal() {
        let total = 0;
        $('tr[id^="producto-"]').each(function() {
            let quantity = parseInt($(this).find('input.form-control').val());
            let price = parseFormattedNumber($(this).find('td:eq(2)').text().replace('$', ''));
            total += quantity * price;
        });
        $('.cart-subtotal, .cart-total').text('$' + formatNumber(total));
    }

    // Función para actualizar el total de un producto
    function updateProductTotal(row) {
        let quantity = parseInt(row.find('input.form-control').val());
        let price = parseFormattedNumber(row.find('td:eq(2)').text().replace('$', ''));
        let total = quantity * price;
        row.find('td:eq(4)').text('$' + formatNumber(total));
    }

    // Manejar cambios de cantidad (botones + y -)
    $(document).on('click', '.js-btn-minus, .js-btn-plus', function(e) {
        e.preventDefault();
        let $row = $(this).closest('tr');
        let $input = $row.find('input.form-control');
        let oldValue = parseInt($input.val());
        let newVal = $(this).hasClass('js-btn-plus') ? oldValue + 1 : Math.max(oldValue - 1, 1);
        $input.val(newVal);
        updateProductTotal($row);
        updateCartTotal();

        // Actualizar en el servidor
        let productId = $row.attr('id').split('-')[1];
        $.ajax({
            url: 'update_quantity.php',
            type: 'POST',
            data: { id: productId, quantity: newVal },
            error: function() {
                alert('Error al actualizar la cantidad');
            }
        });
    });

    // Manejar cambios de cantidad ingresados manualmente
    $(document).on('input', 'input.form-control', function() {
        let $row = $(this).closest('tr');
        let newVal = Math.max(parseInt($(this).val()), 1);  // Asegura que el valor sea al menos 1
        $(this).val(newVal);
        updateProductTotal($row);
        updateCartTotal();

        // Actualizar en el servidor
        let productId = $row.attr('id').split('-')[1];
        $.ajax({
            url: 'update_quantity.php',
            type: 'POST',
            data: { id: productId, quantity: newVal },
            error: function() {
                alert('Error al actualizar la cantidad');
            }
        });
    });

    // Inicializar totales
    updateCartTotal();
});

            </script>

    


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