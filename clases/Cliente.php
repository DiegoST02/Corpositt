<?php
  class Cliente
  {

    function agregarCliente($nombre, $nombreempresa, $telefono, $correo, $comentarios)
    { //Se insertan datos en los campos
        $SQL_Ins_Clientes = 
        "INSERT INTO cliente(nombre, nombreempresa, telefono, correo, comentarios)
         VALUES ('$nombre', '$nombreempresa', '$telefono', '$correo', '$comentarios')";
        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Ins_Clientes);
        $bd->cerrarBD();
    }

    //Se elimina un articulo, recibe la query
    function eliminarCliente($cliente)
    {
      $SQL_Eli_Articulo = 
			" DELETE FROM cliente
				WHERE idcliente = $cliente;
			";
//Se inicia la instancia de la BD y se realiza una transacción, se envia una query que se definio arriba 
      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Eli_Articulo);
      $bd->cerrarBD(); //Se cierra la BD
    }

    function buscarTodos()
	  {//Despliega los articulos 
      $SQL_Bus_Clientes = 
      "SELECT idcliente, 
      nombre, 
      nombreempresa, 
      telefono, 
      correo, 
      comentarios
	    FROM cliente;";

		  $bd = new BD();
		  $bd->abrirBD();
		  $transaccion_1 = new Transaccion($bd->conexion);
		  $transaccion_1->enviarQuery($SQL_Bus_Clientes);
		  $bd->cerrarBD();
		  return ($transaccion_1->traerRegistros());
    }

     function modificarCliente($cliente,$nombre, $nombreempresa, $telefono, $correo, $comentarios)
    {
        $SQL_Act_Cliente = 
        "UPDATE cliente
          SET nombre = '$nombre', 
          nombreempresa = '$nombreempresa', 
          telefono = '$telefono', 
          correo = '$correo', 
          comentarios = '$comentarios'
          WHERE idcliente = $cliente;
        ";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Act_Cliente);
        $bd->cerrarBD();
    }

    function buscarCliente($intCliente){

      $SQL_Bus_Clientes = 
      "SELECT idcliente, 
      nombre, 
      nombreempresa, 
      telefono, 
      correo, 
      comentarios
	    FROM cliente WHERE idcliente = $intCliente;";
  
      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Bus_Clientes);
      $obj_Curso = $transaccion_1->traerObjeto(0);
      $bd->cerrarBD();
      return ($transaccion_1->traerObjeto(0));
    }
  
  }
?>