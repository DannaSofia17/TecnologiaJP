
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Administrador</title>
  <link rel="shortcut icon" href="../assets/images/img/Logo.png" type="image/x-icon">
  <!-- Link Styles -->
  <link rel="stylesheet" href="Assets/css/estilo.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
    <div class="text">Bienvenido a tu dashboard de Administrador.</div>
    <div class="text2">En este apartado podrás encontrar la información de las órdenes y los productos que necesites, y podrás modificarla si es necesario.</div>
  </section>
  <!-- Scripts -->
  <script src="Assets/script.js/funciones.js"></script>
</body>
</html>