<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../assets/images/img/Logo.png" type="image/x-icon">
<title>Ventas</title>

<link rel="stylesheet" href="Assets/css/estilo.css">
<link rel="stylesheet" href="Assets/css/boton.css">
<link rel="stylesheet" href="Assets/css/ventas.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Links contenido-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>

<script src="Assets/script.js/funciones.js"></script>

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
        <a href="#">
        <i class="bx bxs-info-circle"></i>
        <span class="link_name">Mi información</span>
        </a>
        <span class="tooltip">Mi información</span>
    </li>

    <li>
        <a href="#">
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

<div class="text3">Ventas</div>

<div class="container" style="margin-top: 80px;padding: 10px">

    <div class="card" style="margin-bottom: 20px;padding: 10px">
        <div class="card-body">
            <form id="frmventa">
                <div class="row">

                <div class="col-md-3">
                        <div class="form-group">
                            <label for="nombre" class="bi bi-box-seam-fill"> Nombre </label>
                            <input type="hidden" id="id_prod" name="id_prod">
                            <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre producto" onkeyup="buscarproducto(event)">
                        </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="precio" class="bi bi-currency-dollar"> Precio </label>
                        <input id="precio" class="form-control" type="text" name="precio" placeholder="Precio" disabled>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="cantidad" class="bi bi-boxes"> Cantidad </label>
                        <input id="cantidad" class="form-control" type="text" name="cantidad" placeholder="cantidad">
                    </div>
                </div>

                <div class="col-md-2">
                        <div class="form-group">
                            <label for="descuento" class="bi bi-percent"> Descuento </label>
                            <input id="descuento" class="form-control" type="number" name="descuento" placeholder="Descuento" onkeyup="calculardescuento(event)">
                        </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="Sub_total" class="bi bi-currency-exchange"> Sub Total </label>
                        <input id="Sub_total" class="form-control" type="text" name="Sub_total" placeholder="Sub total" disabled>
                    </div>
                </div>

                <input type="hidden" id="precio_hidden" name="precio">
                <input type="hidden" id="Sub_total_hidden" name="Sub_total">

                <button id="btn_registrarventa" class="btn btn-primary" type="button" onclick="registrarymodificarventa(event)"><i class="bi bi-plus-lg"></i> Agregar producto</button>

            </div>
        </div>
    </form>
    </div>
</div> 
<div class="tablaventa" >
<table id="tablaventas" class="table table-striped table-bordered table-hover">
    <thead>
        <tr>
            <th>Id prod</th>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Descuento</th>
            <th>Sub total</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="tblVenta">
    </tbody>
</table>
</div>

<div id="calculartotalypdf" class="row">
    <div class="col-md-4">
        <div class="totalapagar">
            <div class="form-group">
                <label for="total" class="font-weight-bold">Total a pagar</label>
                <input id="total" class="form-control" type="text" name="total" placeholder="total" disabled>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <form id="formulariocalculartotal">
            <div class="campos separated">
                <div class="row">
                    <div class="col-md-4">
                        <label for="Precio_pagado" class="bi bi-cash"> Precio pagado </label>
                        <input id="Precio_pagado" class="form-control" type="text" name="Precio_pagado" placeholder="Pago" onkeyup="calculardevuelta(event)" required>
                    </div>
                    <div class="col-md-4">
                        <label for="valor_devuelto" class="bi bi-cash-coin"> Valor devuelto </label>
                        <input id="valor_devuelto" class="form-control" type="text" name="valor_devuelto" placeholder="Devuelta" disabled>
                    </div>
                    <div class="col-md-4">
                        <label for="cliente" class="bi bi-person-bounding-box"> Cliente </label>
                        <input id="cliente" class="form-control" type="text" name="cliente" placeholder="cliente">
                    </div>
                    <div class="col-md-4 campocedula_telefono">
                        <label for="cedula" class="bi bi-person-vcard"> Cedula </label>
                        <input id="cedula" class="form-control" type="text" name="cedula" placeholder="Cedula">
                    </div>
                    <div class="col-md-4 campocedula_telefono">
                        <label for="telefono" class="bi bi-telephone-fill"> Telefono </label>
                        <input id="telefono" class="form-control" type="text" name="telefono" placeholder="Telefono">
                    </div>
                    <div class="col-md-4 campocedula_telefono">
                        <label for="correo" class="bi bi-envelope-at-fill"> Correo </label>
                        <input id="correo" class="form-control" type="email" name="correo" placeholder="Correo">
                    </div>
                </div>
                <div class="row campos tipoventa_metodopago">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tipo_venta" class="bi bi-shop"> Tipo venta </label>
                            <select id="tipo_venta" class="form-control" name="tipo_venta">
                            <option value="" disabled selected>Seleccione una opción</option>
                                <option value="Fisica">Física</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="metodo_pago" class="bi bi-credit-card"> Metodo pago </label>
                            <select id="metodo_pago" class="form-control" name="metodo_pago" required>
                                <option value="" disabled selected>Metodo pago</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <button id="botongenerarcompra" class="btn btn-primary mt-2 btn-block" type="button" onclick="generarcompra()">Generar venta</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!------------------------------------------------------------------------------------------------------------------------>      

<script>
const base_url = "<?php echo base_url ?>";
</script>
</div>
</section>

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

</section>

<!-- Scripts -->
<script src="Assets/script.js/script.js"></script>
<script src="Assets/script.js/ventas.js"></script>

<script src="Assets/script.js/sweetalert2.all.min.js"></script>
</body>
</html>