<?php 
error_reporting(0);
?>
<section id="carrusel">
  <div id="carousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../recursos/img/corp1.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="../recursos/img/corp2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
     <img src="../recursos/img/corp3.jpg" class="d-block w-100" alt="...">
    </div>

    <div class="overlay">
      <div class="container">
        <div class="row">
          <div class="col-md-6 offset-md-6 text-justify">
            <h1>Sistema de gestión de custodias</h1>
            <p class="d-none d-md-block">Este sistema permite a CORPOSITT controlar eficientemente las operaciones de custodia de envíos por carretera, incluyendo rutas, vehículos, custodios y clientes atendidos.</p>
            <a href="#" class="btn btn-outline-light" id="btn_custodias_adm">Administrar custodias</a>
          </div>
        </div>
      </div>
    </div>

  </div>

</div>

</section>

<section class="catalogos mt-4">
  <div class="container">
    <div class="row">
      <div class="col text-center text-uppercase">
        <small><b>Administra</b></small>
        <h3>Los catálogos</h3>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card">
          <img class="card-img-top" src="../recursos/img/automoviles.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Automóviles</h5>
            <p class="card-text">Este módulo permite registrar y administrar los automóviles utilizados en los servicios de custodia, asegurando su disponibilidad y seguimiento.</p>
            <button type="button" class="btn btn-primary" id="btn_automoviles_mod">Ir al módulo</button>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card">
          <img class="card-img-top" src="../recursos/img/clientes.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Clientes</h5>
            <p class="card-text">Este módulo permite gestionar el catálogo de clientes a los que CORPOSITT ofrece servicios, facilitando su contacto y seguimiento operativo.</p>
            <button type="button" class="btn btn-primary" id="btn_clientes_mod">Ir al módulo</button>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card">
          <img class="card-img-top" src="../recursos/img/custodios.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Custodios</h5>
            <p class="card-text">Este módulo permite administrar la información de los custodios encargados de garantizar la seguridad de cada envío en carretera.</p>
            <button type="button" class="btn btn-primary" id="btn_custodios_mod">Ir al módulo</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section id="introduccion">
  <div class="container-fluid">
    <div class="row">
      <div class="col-3 pt-5">
        <img src="../recursos/img/custodio_index.png" alt="" class="ms-5">
      </div>
      <div class="col-9 pt-5">
        <h2 class="mt-4 me-4">Recomendaciones</h2>
        <p>Consejos para un mejor uso del sistema de custodia:</p>
        <ul>
          <li>Evita compartir tus credenciales con otros usuarios.</li>
          <li>Verifica las asignaciones diarias de rutas y custodios.</li>
          <li>Elimina registros obsoletos para mantener la base de datos actualizada.</li>
          <li>Consulta los reportes de asignaciones y vehículos utilizados.</li>
        </ul>

        <p><b>Si tienes problemas mandanos un correo a soporte@corpositt.com</b></p>
      </div>
    </div>
  </div>
</section>
