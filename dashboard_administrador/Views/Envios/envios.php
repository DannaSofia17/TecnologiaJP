
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../assets/images/img/Logo.png" type="image/x-icon">
<title>Envios</title>

<link rel="stylesheet" href="Assets/css/estilo.css">
<link rel="stylesheet" href="Assets/css/boton.css">
<link rel="stylesheet" href="Assets/css/envios.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Links contenido-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
<div class="sidebar">
    <div class="logo_details">
    <div class="logo_name"><a href="Home" style="text-decoration:none; color:white">Dashboard</a></div>
    <i class="bx bx-menu" id="btn"></i>
    </div>

    <ul class="nav-list">

    <li>
        <a href="Productos">
            <i class='bx bxs-component'></i>
            <span class="link_name">Existencias</span>
        </a>
        <span class="tooltip">Existencias</span>
    </li>

    <li>
        <a href="Proveedores">
        <i class='bx bxs-user-detail'></i>            
        <span class="link_name">Proveedores</span>
        </a>
        <span class="tooltip">Proveedores</span>
    </li>

    <li>
        <a href="Entradas">
          <i class="bx bxs-box"></i>
          <span class="link_name">Entradas</span>
        </a>
        <span class="tooltip">Entradas</span>
    </li>

    <li class="menu-item">
        <a href="Ventas" class="dropdown-toggle">
            <i class="bx bx-cart-alt"></i>
            <span class="link_name">Ventas</span>
        </a>
        <span class="tooltip">Ventas</span>
    </li>

    <li>
        <a href="reportes">
          <i class="bx bxs-receipt"></i>
          <span class="link_name">Historial Ventas</span>
        </a>
        <span class="tooltip">Historial Ventas</span>
    </li>

    <li>
        <a href="envios">
          <i class='bx bx-car'></i>
          <span class="link_name">Envios</span>
        </a>
        <span class="tooltip">Envios</span>
    </li>

    <li>
        <a href="usuarios">
          <i class="bx bx-user"></i>
          <span class="link_name">Usuarios</span>
        </a>
        <span class="tooltip">Usuarios</span>
    </li>

    <li>
        <a href="Ajustes">
          <i class="bx bx-cog"></i>
          <span class="link_name">Ajustes</span>
        </a>
        <span class="tooltip">Ajustes</span>
    </li>

    <li id="regresar">
        <a href="../index.php">
        <i class="bx bx-log-out" id="log_out"></i>
        <span class="link_name">Volver al inicio</span>
        </a>
        <span class="tooltip">Volver al inicio</span>
    </li>
    </ul>
</div>

<section class="home-section">

<div class="text3">Envios</div>

<div class="container" style="margin-top: 100px;padding: 10px">

    <table id="tablax" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Tipo entrega</th>
                <th>Metodo pago</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

        <!------------------------------------------MODAL PARA AGREGAR DATOS A LA BASE DE DATOS--------------------------------->
        <div id="nuevo_envio" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title">Detalles del Envío</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" id="frmEnvio">
                            <!-- Información del Usuario -->
                             <p>Información Usuario</p>
                            <div class="form-group">
                                <label for="nombre_u">Nombre del Usuario</label>
                                <input id="nombre_u" class="form-control" type="text" name="nombre_u" readonly>
                            </div>
                            <div class="form-group">
                                <label for="correo_u">Correo</label>
                                <input id="correo_u" class="form-control" type="email" name="correo_u" readonly>
                            </div>
                            <div class="form-group">
                                <label for="num_contacto_u">Número de Contacto</label>
                                <input id="num_contacto_u" class="form-control" type="text" name="num_contacto_u" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tipo_documento">Tipo de Documento</label>
                                <input id="tipo_documento" class="form-control" type="text" name="tipo_documento" readonly>
                            </div>
                            <div class="form-group">
                                <label for="num_doc">Número de Documento</label>
                                <input id="num_doc" class="form-control" type="text" name="num_doc" readonly>
                            </div>

                            <!-- Información del Envío -->
                            <p>Información envio</p>
                            <div class="form-group">
                                <label for="id_envio">Id envio</label>
                                <input id="id_envio" class="form-control" type="text" name="id_envio" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tipo_entrega">Tipo de Entrega</label>
                                <input id="tipo_entrega" class="form-control" type="text" name="tipo_entrega" readonly>
                            </div>
                            <div class="form-group">
                                <label for="municipio">Municipio</label>
                                <input id="municipio" class="form-control" type="text" name="municipio" readonly>
                            </div>
                            <div class="form-group">
                                <label for="departamento">Departamento</label>
                                <input id="departamento" class="form-control" type="text" name="departamento" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tipo_via">Tipo de via</label>
                                <input id="tipo_via" class="form-control" type="text" name="tipo_via" readonly>
                            </div>
                            <div class="form-group">
                                <label for="numero_via_prefijo">Número via prefijo</label>
                                <input id="numero_via_prefijo" class="form-control" type="text" name="numero_via_prefijo" readonly>
                            </div>
                            <div class="form-group">
                                <label for="numero_via_generadora_prefijo">Número via generadora prefijo</label>
                                <input id="numero_via_generadora_prefijo" class="form-control" type="text" name="numero_via_generadora_prefijo" readonly>
                            </div>
                            <div class="form-group">
                                <label for="numero_placa">Número placa</label>
                                <input id="numero_placa" class="form-control" type="text" name="numero_placa" readonly>
                            </div>
                            <div class="form-group">
                                <label for="complemento_direccion">Complemento de dirección</label>
                                <input id="complemento_direccion" class="form-control" type="text" name="complemento_direccion" readonly>
                            </div>
                            <div class="form-group">
                                <label for="notas_envio">Notas de envio</label>
                                <input id="notas_envio" class="form-control" type="text" name="notas_envio" readonly>
                            </div>

                            <!-- Información de los Productos -->
                            <p>Información productos</p>
                            <div id="productos-container"></div>
                            
                            <!-- Información de la Compra -->
                            <p>Información compra</p>
                            <div class="form-group">
                                <label for="fecha_compra">Fecha de Compra</label>
                                <input id="fecha_compra" class="form-control" type="text" name="fecha_compra" readonly>
                            </div>
                            <div class="form-group">
                                <label for="total">Total de la Compra</label>
                                <input id="total" class="form-control" type="text" name="total" readonly>
                            </div>
                            <div class="form-group">
                                <label for="id_metodo_pago">Método de pago</label>
                                <input id="id_metodo_pago" class="form-control" type="text" name="id_metodo_pago" readonly>
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer">
                        <button id="btnSalir" type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
                    </div>
                </div>
            </div>
        </div>

<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.4.1.js"
integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous">
</script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


<!-- DATATABLES -->
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js">
</script>

<!-- BOOTSTRAP -->
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const base_url = "<?php echo base_url ?>";
</script>
</div>
</section>

<!-- Scripts -->
<script src="Assets/script.js/script.js"></script>
<script src="Assets/script.js/funciones.js"></script>
<script src="Assets/script.js/envios.js"></script>

<script src="Assets/script.js/sweetalert2.all.min.js"></script>
</body>
</html>