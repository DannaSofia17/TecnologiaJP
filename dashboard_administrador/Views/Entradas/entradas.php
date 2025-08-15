<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../assets/images/img/Logo.png" type="image/x-icon">
<title>Entradas</title>

<link rel="stylesheet" href="Assets/css/estilo.css">
<link rel="stylesheet" href="Assets/css/boton.css">
<link rel="stylesheet" href="Assets/css/entradas.css">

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

  <div class="text3">Entradas</div>

  <div class="container" style="margin-top: 100px;padding: 10px">

    <button type="button" class="button mb-3" onclick="frmEntradas();" style="width: 250px; display: flex; justify-content: center;">
      <span class="button__text" style="margin-right: 70px;">Nueva entrada</span>
      <span class="button__icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" viewBox="0 0 24 24" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" height="24" fill="none" class="svg">
          <line y2="19" y1="5" x2="12" x1="12"></line>
          <line y2="12" y1="12" x2="19" x1="5"></line>
        </svg>
      </span>
    </button>

    <table id="tablax" class="table table-striped table-bordered" style="width:auto">
        <thead>
            <tr>
                <th>Proveedor</th>
                <th>Producto</th>
                <th>Precio entrada</th>
                <th>Cantidad</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!------------------------------------------MODAL PARA AGREGAR DATOS A LA BASE DE DATOS--------------------------------->
    <div id="nueva_entrada" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="false">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="title">Nueva entrada</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
            <div class="modal-body">
              <form method="POST" id="frmentrada">
                <div class="form-group">
                  <label for="proveedor">Proveedor</label>
                  <select id="proveedor" class="form-control" name="proveedor">
                  </select>
                </div>

                <div class="form-group">
                  <label for="producto">Producto</label>
                  <input type="hidden" id="id_prod" name="id_prod">
                  <input id="producto" class="form-control" type="text" name="producto" placeholder="Producto" autocomplete="off">
                  <div id="sugerencias-productos" class="sugerencias"></div>
                </div>

                <div class="form-group">
                  <label for="cantidad">Cantidad</label>
                  <input id="cantidad" class="form-control" type="text" name="cantidad" placeholder="Cantidad">
                </div>

                <div class="form-group">
                  <label for="precio_entrada">Precio entrada</label>
                  <input id="precio_entrada" class="form-control" type="text" name="precio_entrada" placeholder="Precio entrada">
                </div>

                <div class="modal-footer">
                  <button id="btnSalir" type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
                  <button id="btnregistrar" type="button" class="btn btn-primary" onclick="registrarentradas(event);">Registrar</button>      
                </div>
              </form>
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
</section>

<!-- Scripts -->
<script src="Assets/script.js/script.js"></script>
<script src="Assets/script.js/entradas.js"></script>
<script src="Assets/script.js/funciones.js"></script>

<script src="Assets/script.js/sweetalert2.all.min.js"></script>
</body>
</html>