<!DOCTYPE html>
<html lang="es">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Sistema de gestión de custodias" content="">
    <meta name="CORPOSITT" content="">

    <!-- Título -->
    <title>Corpositt</title>
    <link rel="icon" href="../recursos/img/icon.png" type="image/png">


    <!-- Referencias -->

    <!-- Iconos -->
    <link href="../recursos/fontawesome/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Icono de la pestaña -->
    <link rel="../recursos/shortcut icon" href="../recursos/favicon.ico"/>
    <!-- Alertify -->
    <link rel="stylesheet" type="text/css" href="../recursos/alertify/css/alertify.css">
    <link rel="stylesheet" type="text/css" href="../recursos/alertify/css/alertify.rtl.css">
	  <link rel="stylesheet" type="text/css" href="../recursos/alertify/css/themes/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../recursos/alertify/css/themes/bootstrap.rtl.css">
    <!-- Bootstrap 4 -->
    <link href="../recursos/css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="../recursos/css/bootstrap.css.map" rel="stylesheet" type="text/css">
    <link href="../recursos/css/style.css" rel="stylesheet" type="text/css">
    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.css">
  </head>

  <body>

    <main>



<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="#"><img src="../recursos/img/corpositt_logo.png" alt="" width="130px"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-4 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="#" aria-current="page" id="btn_inicio"><i class="fa-solid fa-house"></i> Inicio</a>
        </li>
         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa-solid fa-folder-open"></i> Catalogos </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" id="btn_automoviles"><i class="fa-solid fa-car"></i> Automoviles</a></li>
            <li><a class="dropdown-item" href="#" id="btn_clientes"><i class="fa-solid fa-briefcase"></i> Clientes</a></li>
            <li><a class="dropdown-item" href="#" id="btn_custodios"><i class="fa-solid fa-person-military-pointing"></i> Custodios</a></li>
          </ul>
        </li>
     
        <li class="nav-item">
          <a class="nav-link" href="#" id="btn_rutas" aria-current="page"><i class="fa-solid fa-route"></i> Rutas</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#" id="btn_custodias" aria-current="page"><i class="fa-solid fa-shield"></i> Custodias</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
