<?php
session_start();
include './carritoconexion.php';

// Función para buscar usuario por documento (modificada para depuración)
function buscarUsuarioPorDocumento($conexion, $tipoDocumento, $numDocumento) {
    $sql = "SELECT * FROM usuarios WHERE tipo_documento = ? AND num_doc = ?";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        return ['error' => 'Error en la preparación de la consulta: ' . $conexion->error];
    }
    $stmt->bind_param("ss", $tipoDocumento, $numDocumento);
    if (!$stmt->execute()) {
        return ['error' => 'Error en la ejecución de la consulta: ' . $stmt->error];
    }
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();
    return $usuario ? $usuario : ['error' => 'Usuario no encontrado'];
}

function obtenerSiguienteIdCompra($conexion) {
    // Utilizamos una subconsulta para obtener el máximo id_compra
    $sql = "SELECT COALESCE(MAX(id_compra), 0) + 1 AS siguiente_id FROM (
                SELECT id_compra FROM detalle_carrito
                UNION ALL
                SELECT id_compra FROM compras
            ) AS todos_los_id";
    
    $result = $conexion->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row['siguiente_id'];
    }
    
    // Si algo falla, retornamos 1 como valor seguro por defecto
    return 1;
}
// Manejar la solicitud AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'verificar_documento') {
    $tipoDocumento = $_POST['tipo_documento'];
    $numDocumento = $_POST['num_documento'];
    
    $usuario = buscarUsuarioPorDocumento($conexion, $tipoDocumento, $numDocumento);
    
    if (isset($usuario['error'])) {
        echo json_encode(['exists' => false, 'message' => $usuario['error']]);
    } else {
        echo json_encode([
            'exists' => true,
            'nombre' => $usuario['nombre_u'],
            'correo' => $usuario['correo_u'],
            'num_contacto' => $usuario['num_contacto_u']
        ]);
    }
    exit;
}

// Función para obtener los métodos de pago desde la base de datos
function obtenerMetodosPago($conexion) {
    $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
    $result = $conexion->query($sql);
    $metodos = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $metodos[$row['id_metodo_pago']] = $row['metodo_pago'];
        }
    }
    return $metodos;
}

// Función para validar campos obligatorios
function validarCamposObligatorios($campos) {
    foreach ($campos as $campo) {
        if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
            return false;
        }
    }
    return true;
}

$error_message = '';

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Definir campos obligatorios
    $campos_obligatorios = ['c_tipo_documento', 'c_doc', 'c_fname', 'c_contacto', 'c_email', 'c_entrega', 'c_pago' ];

    // Validar campos obligatorios
    if (!validarCamposObligatorios($campos_obligatorios)) {
        $error_message = 'Todos los campos obligatorios deben ser completados.';
    } else {
        // Recoger datos del formulario
        $tipo_documento = $_POST['c_tipo_documento'];
        $num_doc = $_POST['c_doc'];
        $nombre = $_POST['c_fname'];
        $num_contacto = $_POST['c_contacto'];
        $correo = $_POST['c_email'];
        $tipo_entrega = $_POST['c_entrega'];
        $metodo_pago = $_POST['c_pago'];
        
        $departamento = isset($_POST['c_departamento']) ? $_POST['c_departamento'] : null;
        $municipio = isset($_POST['c_municipio']) ? $_POST['c_municipio'] : null;
        $tipo_via = isset($_POST['c_direccion']) ? $_POST['c_direccion'] : null;
        $numero_via_prefijo = isset($_POST['c_state_country']) ? $_POST['c_state_country'] : null;
        $numero_via_generadora_prefijo = isset($_POST['c_postal_zip']) ? $_POST['c_postal_zip'] : null;
        $numero_placa = isset($_POST['c_additional_zip']) ? $_POST['c_additional_zip'] : null;
        
        // Campos que pueden ser nulos
        $complemento_direccion = isset($_POST['c_complete_address']) ? $_POST['c_complete_address'] : null;
        $notas_envio = isset($_POST['c_order_notes']) ? $_POST['c_order_notes'] : null;

        // Valores predefinidos de la tienda
        $tienda_departamento = 'Antioquia';
        $tienda_municipio = 'Medellín';
        $tienda_tipo_via = 'Calle';
        $tienda_numero_via_prefijo = '46';
        $tienda_numero_via_generadora_prefijo = '51a';
        $tienda_numero_placa = '26';
        $tienda_complemento_direccion = 'San Andresito principal - Local 114';

        // Determinar qué valores usar basados en el tipo de entrega
        if ($tipo_entrega === 'Tienda') {
            $departamento = $tienda_departamento;
            $municipio = $tienda_municipio;
            $tipo_via = $tienda_tipo_via;
            $numero_via_prefijo = $tienda_numero_via_prefijo;
            $numero_via_generadora_prefijo = $tienda_numero_via_generadora_prefijo;
            $numero_placa = $tienda_numero_placa;
            $complemento_direccion = $tienda_complemento_direccion;
        }
        
        $usuario = buscarUsuarioPorDocumento($conexion, $tipo_documento, $num_doc);

        if (isset($usuario['error'])) {
            // Si el usuario no existe, lo insertamos
            $sql_usuario = "INSERT INTO usuarios (nombre_u, correo_u, num_contacto_u, estado, fecha_u, id_rol, pass, tipo_documento, num_doc) 
                            VALUES (?, ?, ?, 'activo', NOW(), 3, '', ?, ?)";
            $stmt = $conexion->prepare($sql_usuario);
            if (!$stmt) {
                die("Error en la preparación de la consulta de usuario: " . $conexion->error);
            }
            $stmt->bind_param("sssss", $nombre, $correo, $num_contacto, $tipo_documento, $num_doc);
            if (!$stmt->execute()) {
                die("Error en la ejecución de la consulta de usuario: " . $stmt->error);
            }
            $id_u = $conexion->insert_id;
        } else {
            // Si el usuario ya existe, usamos su ID
            $id_u = $usuario['id_u'];
        }

        // Insertar envío
        $sql_envio = "INSERT INTO envios (tipo_entrega, fecha_envio, departamento, municipio, tipo_via, numero_via_prefijo, numero_via_generadora_prefijo, numero_placa, complemento_direccion, notas_envio, estado_envio, id_u) 
                      VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?,'No aprobado', ?)";
        $stmt = $conexion->prepare($sql_envio);
        if (!$stmt) {
            die("Error en la preparación de la consulta de envío: " . $conexion->error);
        }
        $stmt->bind_param("sssssssssi", $tipo_entrega, $departamento, $municipio, $tipo_via, $numero_via_prefijo, $numero_via_generadora_prefijo, $numero_placa, $complemento_direccion, $notas_envio, $id_u);
        if (!$stmt->execute()) {
            die("Error en la ejecución de la consulta de envío: " . $stmt->error);
        }
        $id_envio = $stmt->insert_id;

        // Calcular el total de la compra
        $total = 0;
        if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $producto) {
                $total += $producto['precio_prod'] * $producto['cantidad'];
            }
        }

        $nuevo_id_compra = obtenerSiguienteIdCompra($conexion);

        // Insertar la nueva compra
        $sql_compra = "INSERT INTO detalle_carrito (id_compra, fecha_compra, total, id_metodo_pago, id_envio) 
                    VALUES (?, NOW(), ?, ?, ?)";
        $stmt = $conexion->prepare($sql_compra);
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $conexion->error);
        }
        $stmt->bind_param("idii", $nuevo_id_compra, $total, $metodo_pago, $id_envio);
        if (!$stmt->execute()) {
            die("Error al ejecutar la consulta: " . $stmt->error);
        }

        // Insertar los detalles de la compra
        $sql_detalle = "INSERT INTO compras (id_compra, id_prod, nom_prod, precio_prod, cantidad, descuento, sub_total) 
                        VALUES (?, ?, ?, ?, ?, 0, ?)";
        $stmt = $conexion->prepare($sql_detalle);
        if (!$stmt) {
            die("Error en la preparación de la consulta de detalles: " . $conexion->error);
        }
        if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $producto) {
                $sub_total = $producto['precio_prod'] * $producto['cantidad'];
                $stmt->bind_param("iisdid", $nuevo_id_compra, $producto['id_prod'], $producto['nom_prod'], $producto['precio_prod'], $producto['cantidad'], $sub_total);
                if (!$stmt->execute()) {
                    die("Error al insertar detalle de compra: " . $stmt->error);
                }
            }
        }

        $_SESSION['id_compra_actual'] = $nuevo_id_compra;

        echo "Compra guardada exitosamente con ID: " . $nuevo_id_compra;
            
        // Limpieza y finalización del proceso
        $stmt->close();
        $conexion->close();
        
        // Limpiar el carrito
        unset($_SESSION['carrito']);

        // Redirigir a una página de confirmación
        header("Location: paymentconfirmation.php?id_compra=" . $nuevo_id_compra);
        exit();
    }
}

// Obtener métodos de pago
$metodosPago = obtenerMetodosPago($conexion);

// Aquí continuaría el resto del HTML y JavaScript de tu página...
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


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
      <div class="row mb-5">
          <div class="col-md-12">
            <div class="border p-4 rounded" role="alert">
              Eres cliente habitual? Verifica tu documento para registrar tu compra
            </div>
          </div>
        </div>
        <div class="row">
  <div class="col-md-6 mb-5 mb-md-0">
    <h2 class="h2 mb-3 text-black">Registro de pedido</h2>
    
    <div class="p-3 p-lg-5 border">
      <h3 class="h4 mb-3 text-black">Datos de quien hace el pedido</h3>
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
          <label for="c_country" class="text-black">País <span class="text-danger">*</span></label>
          <select id="c_country" class="form-control">
            <option value="1">Colombia</option>    
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_tipo_documento" class="text-black">Tipo de Documento <span class="text-danger">*</span></label>
          <select id="c_tipo_documento" name="c_tipo_documento" class="form-control">
            <option value="Cédula de ciudadania">Cédula de ciudadanía</option>
            <option value="Cédula de extranjería">Cédula de extranjería</option>
            <option value="NIT">NIT</option>
            <option value="Pasaporte">Pasaporte</option>
            <option value="Documento ID Extranjero">Documento ID Extranjero</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_doc" class="text-black">Número de documento <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="number" class="form-control" id="c_doc" name="c_doc">
            <div class="input-group-append">
              <button type="button" class="btn btn-primary" id="verificar_documento">Verificar</button>
            </div>
          </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="c_fname" name="nombre_u" class="text-black">Nombre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="c_fname" name="c_fname">
            </div>
            <div class="col-md-6">
                <label for="c_ncontacto" class="text-black">Número de contacto <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="c_contacto" name="c_contacto">
            </div>
        </div>
        
        <div class="form-group">
          <label for="c_email" class="text-black">Correo Electrónico <span class="text-danger">*</span></label>
          <input type="email" class="form-control" id="c_email" name="c_email">
        </div>
        
        <h3 class="h4 mb-3 text-black">Información de Envío</h3>
        
        <div class="form-group">
          <label for="c_entrega" class="text-black">Tipo de Entrega: <span class="text-danger">*</span></label>
          <select id="c_entrega" name="c_entrega" class="form-control">
            <option value="1">Seleccione el tipo de entrega</option> 
            <option value="Domicilio">Domicilio</option>
            <option value="Tienda">Tienda</option>    
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_pago" class="text-black">Tipo de Pago: <span class="text-danger">*</span></label>
          <select id="c_pago" name="c_pago" class="form-control" required>
            <?php foreach ($metodosPago as $id => $nombre): ?>
              <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($nombre); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_departamento" class="text-black">Departamento: <span class="text-danger">*</span></label>
          <select id="c_departamento" name="c_departamento" class="form-control">
            <option value="">Seleccione un departamento</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_municipio" class="text-black">Municipio: <span class="text-danger">*</span></label>
          <select id="c_municipio" name="c_municipio" class="form-control">
            <option value="">Seleccione primero un departamento</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="c_direccion" class="text-black">Dirección <span class="text-danger">*</span></label>
          <select id="c_direccion" name="c_direccion" class="form-control">
            <option value="Autopista">Autopista</option>                      
            <option value="Av. Carrera">Av. Carrera</option>                      
            <option value="Av. Diagonal">Av. Diagonal</option>                      
            <option value="Av. Transversal">Av. Transversal</option>                      
            <option value="Av. Calle">Av. Calle</option>                      
            <option value="Calle">Calle</option>                      
            <option value="Carrera">Carrera</option>                      
            <option value="Circular">Circular</option>                      
            <option value="Cirunvalar">Cirunvalar</option>                      
            <option value="Diagonal">Diagonal</option>
            <option value="Kilometro">Kilometro</option>
            <option value="Manzana">Manzana</option>                      
            <option value="Transversal">Transversal</option> 
            <option value="Vía">Vía</option>                      
          </select>
        </div><br>
        
        <div class="form-group">
          <div class="input-group">
            <input type="text" class="form-control" id="c_state_country" name="c_state_country" placeholder="Número">
            <div class="input-group-append">
              <span class="input-group-text">#</span>
            </div>
            <input type="text" class="form-control" id="c_postal_zip" name="c_postal_zip" placeholder="Número">
            <div class="input-group-append">
              <span class="input-group-text">-</span>
            </div>
            <input type="text" class="form-control" id="c_additional_zip" name="c_additional_zip" placeholder="Número">
          </div>
        </div>
        <br>
        <div class="form-group">
          <label for="c_complete_address" class="text-black">Completa tu Dirección</label>
          <input type="text" class="form-control" id="c_complete_address" name="c_complete_address" placeholder="Apartamento, Edificio, Interior, Conjunto, etc. (opcional)">
        </div>
        
        <div class="form-group">
          <label for="c_order_notes" class="text-black">Notas</label>
          <textarea name="c_order_notes" id="c_order_notes" cols="30" rows="5" class="form-control" placeholder="Escribe los colores necesiarios de tu producto, si esto no se especifica, no es valido con las especificaciones del producto o no está disponible, se envia a disponibilidad de invetario. Si tienes dudas o sugerencias para la realización de tu envió, nos encantaria tenerlo en cuenta..."></textarea>
        </div><br>
        <div class="form-group">
                <label for="c_terminos" class="text-black" data-toggle="collapse" role="button" aria-expanded="true">
                    <input type="checkbox" value="1" id="c_terminos" name="c_terminos"> 
                    Acepto los términos y condiciones del sitio web www.tecnologiajp.com
                </label> <br> <br>
                <label for="c_autorizacion" class="text-black" data-toggle="collapse" role="button" aria-expanded="true">
                    <input type="checkbox" value="1" id="c_autorizacion" name="c_autorizacion"> 
                    Autorizo que mi información sea almacenada para uso exclusivo de Tecnología JP
                </label> <br><br>
                <label for="c_certificacion" class="text-black" data-toggle="collapse" role="button" aria-expanded="true">
                    <input type="checkbox" value="1" id="c_certificacion" name="c_certificacion"> 
                    Certifico que la dirección de entrega suministrada pertenece a la zona seleccionada, entiendo que no se hacen entregas fuera de cobertura.
                </label> <br><br>
            </div>

      </form>
    </div>
  </div>

  <div class="col-md-6">
    <div class="row mb-5">
      <div class="col-md-12">
        <h2 class="h3 mb-3 text-black">Tu Orden</h2>
        <div class="p-3 p-lg-5 border">
          <table class="table site-block-order-table mb-5">
            <thead>
              <th>Producto</th>
              <th>Total</th>
            </thead>
            <tbody>
              <?php
              $total = 0;
              if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
                  foreach ($_SESSION['carrito'] as $producto) {
                      $subtotal = $producto['precio_prod'] * $producto['cantidad'];
                      $total += $subtotal;
              ?>
                <tr>
                  <td><?php echo htmlspecialchars($producto['nom_prod']); ?> <strong class="mx-2">x</strong> <?php echo $producto['cantidad']; ?></td>
                  <td>$<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                </tr>
              <?php
                  }
              }
              ?>
              <tr>
                <td class="text-black font-weight-bold"><strong>Subtotal del Carrito</strong></td>
                <td class="text-black">$<?php echo number_format($total, 0, ',', '.'); ?></td>
              </tr>
              <tr>
                <td class="text-black font-weight-bold"><strong>Total del Pedido</strong></td>
                <td class="text-black font-weight-bold"><strong>$<?php echo number_format($total, 0, ',', '.'); ?></strong></td>
              </tr>
            </tbody>
          </table>

          <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg py-3 btn-block">Guardar y Continuar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
        </form>
        <!-- </form> -->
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"]');
    const camposObligatorios = ['c_tipo_documento', 'c_doc', 'c_fname', 'c_contacto', 'c_email', 'c_entrega', 'c_pago'];
    const checkboxesObligatorios = ['c_terminos', 'c_autorizacion', 'c_certificacion'];
    
    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            let camposFaltantes = [];
            let checkboxesFaltantes = [];
            
            for (let campo of camposObligatorios) {
                const elemento = document.getElementById(campo);
                if (!elemento || !elemento.value.trim()) {
                    camposFaltantes.push(campo);
                }
            }
            
            for (let checkbox of checkboxesObligatorios) {
                const elemento = document.getElementById(checkbox);
                if (!elemento || !elemento.checked) {
                    checkboxesFaltantes.push(checkbox);
                }
            }
            
            if (camposFaltantes.length > 0 || checkboxesFaltantes.length > 0) {
                let mensajeError = '';
                if (camposFaltantes.length > 0) {
                    mensajeError += 'Por favor, complete todos los campos obligatorios.\n';
                }
                if (checkboxesFaltantes.length > 0) {
                    mensajeError += 'Por favor, acepte todos los términos y condiciones.';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Campos incompletos',
                    text: mensajeError,
                    confirmButtonText: 'Entendido'
                });
            } else { if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: '¿Confirmar compra?',
                        text: "¿Estás seguro de que deseas proceder con la compra?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, confirmar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else {
                    if (confirm("¿Estás seguro de que deseas proceder con la compra?")) {
                        form.submit();
                    }
                }
            }
        });
    } else {
        console.error('El formulario no se encontró');
    }
    // Código existente para manejar el tipo de entrega y los campos de dirección
    const tipoEntregaSelect = document.getElementById('c_entrega');
    const departamentoSelect = document.getElementById('c_departamento');
    const municipioSelect = document.getElementById('c_municipio');
    const direccionSelect = document.getElementById('c_direccion');
    const formaPagoSelect = document.getElementById('c_pago');
    const estadoInput = document.getElementById('c_state_country');
    const zipInput = document.getElementById('c_postal_zip');
    const zipAdditionalInput = document.getElementById('c_additional_zip');
    const completeDireccionInput = document.getElementById('c_complete_address');

    function deshabilitarCamposDireccion() {
        [departamentoSelect, municipioSelect, direccionSelect, estadoInput, zipInput, zipAdditionalInput, completeDireccionInput].forEach(campo => campo.disabled = true);
    }

    function habilitarCamposDireccion() {
        [departamentoSelect, municipioSelect, direccionSelect, estadoInput, zipInput, zipAdditionalInput, completeDireccionInput].forEach(campo => campo.disabled = false);
    }

    function establecerValoresTienda() {
        departamentoSelect.value = 'Antioquia';
        municipioSelect.value = 'Medellín';
        direccionSelect.value = 'Calle';
        estadoInput.value = '46';
        zipInput.value = '51a';
        zipAdditionalInput.value = '26';
        completeDireccionInput.value = 'San Andresito principal - Local 114';
    }

    tipoEntregaSelect.addEventListener('change', () => {
        if (tipoEntregaSelect.value === 'Domicilio') {
            habilitarCamposDireccion();
            formaPagoSelect.options[1].disabled = true;
            if (formaPagoSelect.value === '2') {
                formaPagoSelect.value = '1';
            }
        } else { // Tienda
            deshabilitarCamposDireccion();
            establecerValoresTienda();
            formaPagoSelect.options[1].disabled = false;
        }
    });

    // Ejecutar la lógica al cargar la página para establecer el estado inicial
    tipoEntregaSelect.dispatchEvent(new Event('change'));
});
if (typeof Swal === 'undefined') {
    console.error('SweetAlert2 no está definido. Asegúrate de que esté correctamente incluido.');
}
$(document).ready(function() {
        $('#verificar_documento').click(function() {
            var tipoDocumento = $('#c_tipo_documento').val();
            var numDocumento = $('#c_doc').val();
            
            if (!numDocumento) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Por favor, ingrese un número de documento.',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                url: '<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>',
                method: 'POST',
                data: {
                    action: 'verificar_documento',
                    tipo_documento: tipoDocumento,
                    num_documento: numDocumento
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Respuesta del servidor:', response); // Para depuración
                    if (response.exists) {
                        $('#c_fname').val(response.nombre);
                        $('#c_email').val(response.correo);
                        $('#c_contacto').val(response.num_contacto);
                        Swal.fire({
                            icon: 'success',
                            title: 'Usuario encontrado',
                            text: 'Los datos han sido completados automáticamente.',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Usuario no encontrado',
                            text: response.message || 'Por favor, complete sus datos manualmente.',
                            confirmButtonText: 'Entendido'
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Error AJAX:', textStatus, errorThrown);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al verificar el documento. Por favor, inténtelo de nuevo.',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });

</script>

</body>

</html>