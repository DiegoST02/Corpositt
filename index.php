<!DOCTYPE html>
<html lang="es">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="SICENAPYME">
    <meta name="author" content="">

    <!-- Título de la página -->
    <title>Inicio de sesión</title>

    <!-- Referencias -->

    <!-- Iconos -->
    <link href="recursos/fontawesome/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Icono de la pestaña -->
    <link rel="recursos/shortcut icon" href="recursos/favicon.ico"/>
    <!-- Alertify -->
    <link rel="stylesheet" type="text/css" href="recursos/alertify/css/alertify.css">
    <link rel="stylesheet" type="text/css" href="recursos/alertify/css/alertify.rtl.css">
    <link rel="stylesheet" type="text/css" href="recursos/alertify/css/themes/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="recursos/alertify/css/themes/bootstrap.rtl.css">
    <!-- Bootstrap 4 -->
    <link href="recursos/css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="recursos/css/bootstrap.css.map" rel="stylesheet" type="text/css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">
    <link href="recursos/css/styleLogin.css" rel="stylesheet" type="text/css">

  </head>

  <!-- Card de login -->
  <body class="bg-light d-flex justify-content-center align-items-center vh-100 banner">
  <section class="login-container">
      <div class="row shadow-lg overflow-hidden m-auto" style="max-width: 1000px; height: 500px;">
          <div class="col-md-6 bg-white d-flex flex-column justify-content-center align-items-center p-5">
          <h2 class="mb-4">Iniciar Sesión</h2>
          <form class="w-100" name="frm_acceso" method='POST' action='modulos/ControlAcceso.php'>

            <div class="form-floating mb-3">
              <input type="text" class="form-control rounded-pill" name="strUsuario" id="strUsuario" class="form-control" placeholder="Usuario" required="required" autofocus="autofocus">
              <label for="floatingInput" class="form-label"><i class="fa-solid fa-user"></i> Usuario</label>
            </div>

            <div class="form-floating mb-4">
              <input type="password" class="form-control rounded-pill" name="strContrasena" id="strContrasena" class="form-control" placeholder="Contraseña" required="required">
              <label for="floatingPassword" class="form-label"><i class="fa-solid fa-key"></i> Contraseña</label>
            </div>

            <div class="form-group" style="text-align: center;">
              <input type="checkbox" id="ver1" class="ver" onChange="hideOrShowPassword()" />
              <label class="text mb-2" style="color:#0C4590">&nbsp;Mostrar contraseña</label>
            </div>

            <button type="submit" class="btn btn-lg rounded-pill w-100 mb-2" id="btn-inicio"> Entrar</button>
          </form>
          <p><a href="#" class="link-underline-primary">¿Olvidaste tu contraseña?</a></p>
        </div>
  
        <div class="col-md-6 p-0 d-flex flex-column justify-content-center align-items-center text-center welcome">
          <h2>¡Bienvenido a Corpositt!</h2>
          <p class="mt-2">¿No tienes una cuenta?</p>
          <button type="button" class="btn rounded-pill" style="color: white;" id="btn-inicio">Registrarse</button>
        </div>
  
      </div>
    </section>

  


  </body>
  <script src="sistema/login.js"></script>
  <!-- JQuery -->
    <script src="recursos/js/jquery-3.4.1.js"></script>
    <!-- DropItemps -->
    <script src="recursos/js/bootstrap.bundle.js"></script>
    <!-- Alertify -->
    <script src="recursos/alertify/alertify.js"></script>
    <!-- Direcciones del sistema -->
    <script src="sistema/recursos/body.js"></script>
</html>

