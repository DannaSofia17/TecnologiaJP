<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="Assets/img/logo.png" type="image/x-icon">
  <title>Usuarios</title>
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

    <div class="text3">Usuarios</div>

      <div class="container" style="margin-top: 100px;padding: 10px">

        <div class="filterRol" style="margin-bottom: 40px; width: 200px">
          <label for="filterRol">Filtrar por Rol:</label>
          <select id="filterRol" class="form-control">
              <option value="0">Todos</option>
              <option value="1">Administradores</option>
              <option value="2">Trabajadores</option>
              <option value="3">Clientes</option>
          </select>
        </div>


        <table id="tablax" class="table table-striped table-bordered" style="width:auto">
            
          <thead>
            <th>Rol</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Telefono</th>
            <th>Estado</th>    
            <th>Acciones</th>
          </thead>
          <tbody>
          </tbody>
        </table>

        <script>
          const base_url = "<?php echo base_url ?>";
        </script>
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

</section>

<!-- Scripts -->
<script src="Assets/script.js/usuarios.js"></script>
<script src="Assets/script.js/sweetalert2.all.min.js"></script>
</body>
</html>