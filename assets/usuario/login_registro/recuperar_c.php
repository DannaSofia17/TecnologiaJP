

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="assets/usuario/css/recuperar.css">
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="sweetalert2.all.min.js"></script>

  <link rel="shortcut icon" href="./assets/usuario/img/logo.png" type="image/x-icon">
  <title>Tecnología JP</title>
</head>

<body>
  <main>
    <div class="box-lr-rc">
      <div class="inner-box-lr">
        <div class="forms-wrap-lr">

        
          <!-- Formulario Login -->
          <form action="assets/usuario/modulos/login_registro/codigo_ingresar.php" method="post" name="form" autocomplete="off" class="sign-in-form-lr">
            <div class="logo-lr">
              <img src="assets/usuario/img/logo.png" alt="Tecnología JP" />
              <h4>Tecnología JP</h4>
            </div>

            <div class="heading-lr">
              <h1>Ya habías comprado anteriormente?</h1>
              <br><br>
              <h3>Si es tu primera vez comprando por nuestro sitio web, regístrate para realizar tu compra</h3>
                <br><br>
            </div>

            <div class="actual-form-lr">
              <div class="input-wrap-lr">
                <input type="email" name="email" minlength="4" class="input-field" autocomplete="off" required />
                <label>Correo electronico</label>
              </div>
              </div>

              <input type="submit" value="Recuperar" class="sign-btn-lr" name="btn_ingresar"/>

           
            </div>
          </form>  

          
        </div>

      </div>
    </div>
  </main>

  <!-- Javascript file -->

  <script src="assets/usuario/js/login_registro.js"></script>
</body>

</html>