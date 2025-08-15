<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="../assets/images/img/Logo.png" type="image/x-icon">
  <title>Existencias</title>
  <!-- Link Styles -->
  <link rel="stylesheet" href="Assets/css/estilo.css">
  <link rel="stylesheet" href="Assets/css/boton.css">

  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- Links contenido-->
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
<script src="Assets/script.js/funcion.js"></script>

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

<!----------------------------------------------------------------TABLA--------------------------------------------------------->

  <section class="home-section">

    <div class="text3">Existencias</div>

      <div class="container" style="margin-top: 100px;padding: 10px">

      <button type="button" class="button mb-3" onclick="frmProductos();">
        <span class="button__text">Nuevo</span>
        <span class="button__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" viewBox="0 0 24 24" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" height="24" fill="none" class="svg"><line y2="19" y1="5" x2="12" x1="12"></line><line y2="12" y1="12" x2="19" x1="5"></line></svg></span>
      </button>

        <table id="tablax" id="tabla" class="table table-striped table-bordered" style="width:auto">
        
          <thead>
            <th>Id</th>
            <th>Nombre</th>  
            <th>Marca</th>
            <th>Estado</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Proveedor</th>
            <th>Categoría</th>
            <th>Foto</th>
            <th>Acciones</th>
          </thead>
          <tbody>
          </tbody>
        </table>

<!------------------------------------------MODAL PARA AGREGAR DATOS A LA BASE DE DATOS--------------------------------->

<div id="nuevo_producto" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="title">Nuevo Producto</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="frmProducto">
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input type="hidden" id="id_prod" name="id_prod">
          <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre">
        </div>

        <div class="form-group">
          <label for="marca">Marca</label>
          <input id="marca" class="form-control" type="text" name="marca" placeholder="Marca">
        </div>

        <div class="form-group" id="modalestado">
          <label for="estado">Estado</label>
          <select id="estado" class="form-control" name="estado">
          <option value="" disabled selected>Seleccione una opción</option>
            <option value="disponible">Disponible</option>
          </select>
        </div>

        <div class="form-group" id="modalcantidad">
          <label for="cantidad">Cantidad</label>
          <input id="cantidad" class="form-control" type="number" name="cantidad" placeholder="Cantidad">
        </div>

        <div class="form-group">
          <label for="precio">Precio Venta</label>
          <input id="precio" class="form-control" type="text" name="precio" placeholder="Precio venta">
        </div>

        <div class="form-group" id="modalpreciocompra">
          <label for="precio_compra">Precio compra</label>
          <input id="precio_compra" class="form-control" type="text" name="precio_compra" placeholder="Precio compra">
        </div>

        <div class="form-group">
          <label for="color">Color</label>
          <input id="color" class="form-control" type="text" name="color" placeholder="color">
        </div>

        <div class="form-group">
          <label for="descripcion">Descripcion</label>
          <input id="descripcion" class="form-control" type="text" name="descripcion" placeholder="descripcion">
        </div>

        <div class="form-group">
          <label for="id_prov">Proveedor</label>
          <select id="id_prov" class="form-control" name="id_prov">
          <option value="" disabled selected>Seleccione una opción</option>
          <?php foreach ($data['proveedor'] as $row): ?>
            <option value="<?php echo $row['id_prov']; ?>">
              <?php echo $row['nom_prov']; ?>  
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="id_categoria">Categoría</label>
          <select id="id_categoria" class="form-control" name="id_categoria"> 
          <option value="" disabled selected>Seleccione una opción</option>
          <?php foreach ($data['categoria'] as $row): ?>
            <option value="<?php echo $row['id_categoria']; ?>">
              <?php echo $row['nom_categoria']; ?>  
            </option>
              <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label>Foto</label>
                <div class="card border-primary">
                    <div class="card-body">
                        <label for="imagen" id="icon-image" class="btn btn-primary"><i class='bx bxs-image'></i></label>
                        <span id="icon-cerrar"></span>
                        <input id="imagen" class="d-none" type="file" name="imagen" onchange="preview(event)">
                        <input type="hidden" id="foto_actual" name="foto_actual">
                        <input type="hidden" id="imagen_a_eliminar" name="imagen_a_eliminar">
                        <img class="img-thumbnail" id="img-preview">
                    </div>
                </div>
            </div>
        </div>

      </div>

      <div class="modal-footer">
        <button id="btnSalir" type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
        <button id="btnregistrar" type="button" class="btn btn-primary" onclick="registrarproductos(event);">Registrar</button>      
      </div>

    </div>
  </div>
</div>
</div>
<!------------------------------------------------------------------------------------------------------------------------>      
<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.4.1.js"
  integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous">
</script>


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
  <script src="Assets/script.js/funcion.js"></script>

  <script src="Assets/script.js/sweetalert2.all.min.js"></script>
</body>
</html>