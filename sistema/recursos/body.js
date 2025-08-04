// Rutas
$(document).ready(function () {
  $("#btn_inicio").click(function () {
    $("#container").load("../sistema/inicio/frm_inicio_reportes.php");
  });

  $("#btn_automoviles").click(function () {
    $("#container").load("../sistema/automoviles/automoviles.php");
  });

  $(document).on("click", "#btn_automoviles_mod", function () {
    $("#container").load("../sistema/automoviles/automoviles.php");
  });

   $("#btn_clientes").click(function () {
    $("#container").load("../sistema/clientes/clientes.php");
  });

  $(document).on("click", "#btn_clientes_mod", function () {
    $("#container").load("../sistema/clientes/clientes.php");
  });

   $("#btn_custodios").click(function () {
    $("#container").load("../sistema/custodios/custodios.php");
  });

  $(document).on("click", "#btn_custodios_mod", function () {
    $("#container").load("../sistema/custodios/custodios.php");
  });

   $("#btn_rutas").click(function () {
    $("#container").load("../sistema/rutas/rutas.php");
  });

   $("#btn_custodias").click(function () {
    $("#container").load("../sistema/custodias/custodias.php");
  });

  $(document).on("click", "#btn_custodias_adm", function () {
    $("#container").load("../sistema/custodias/custodias.php");
  });

});


//Este archivo reedireccionará a las rutas dentro de la página 