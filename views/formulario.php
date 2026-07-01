<?php

require_once "../app/config/Conexion.php";


$conexion = Conexion::conectar();


// Cargar planillas

$sqlPlanilla = "SELECT * FROM cat_planilla";

$stmt = $conexion->prepare($sqlPlanilla);

$stmt->execute();

$planillas = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Cargar ocupaciones

$sqlOcupacion = "SELECT * FROM cat_ocupaciones";

$stmt = $conexion->prepare($sqlOcupacion);

$stmt->execute();

$ocupaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>


<!DOCTYPE html>

<html lang="es">


<head>


<meta charset="UTF-8">


<title>
iTECH Contrataciones
</title>


<link rel="stylesheet" href="../assets/style.css">


</head>


<body>


<div class="contenedor">



<h1>
Registro de Colaborador
</h1>




<form method="POST" action="../app/controllers/ColaboradorController.php">





<h2>
Datos Personales
</h2>



<label>
Identidad
</label>


<input 
type="text"
name="identidad"
required>




<label>
Nombre
</label>


<input 
type="text"
name="nombre"
required>




<label>
Apellido
</label>


<input 
type="text"
name="apellido"
required>




<label>
Edad
</label>


<input 
type="number"
name="edad"
required>




<label>
Tipo de Sangre
</label>


<select name="tipo_sangre">


<option>
O+
</option>

<option>
O-
</option>

<option>
A+
</option>

<option>
A-
</option>

<option>
B+
</option>

<option>
AB+
</option>


</select>





<label>
Sexo
</label>


<select name="sexo">


<option>
Masculino
</option>


<option>
Femenino
</option>


</select>





<label>
Nacionalidad
</label>


<input
type="text"
name="nacionalidad">





<label>
Ruta del colaborador
</label>


<select name="ruta">


<option>
Panamá Este
</option>


<option>
Panamá Oeste
</option>


<option>
Panamá Norte
</option>


</select>





<label>
Correo
</label>


<input
type="email"
name="correo"
required>




<label>
Celular
</label>


<input
type="text"
name="celular"
required>







<h2>
Perfil Laboral
</h2>




<label>
Planilla
</label>


<select name="id_planilla">


<?php foreach($planillas as $p){ ?>


<option value="<?= $p["id_planilla"] ?>">


<?= $p["nombre"] ?>


</option>


<?php } ?>


</select>





<label>
Puesto / Ocupación
</label>


<select name="id_ocupacion">


<?php foreach($ocupaciones as $o){ ?>


<option value="<?= $o["id_ocupacion"] ?>">


<?= $o["nombre"] ?>


</option>


<?php } ?>


</select>





<label>
Salario
</label>


<input

type="number"

step="0.01"

name="salario"

>




<label>
Fecha Inicio
</label>


<input

type="date"

name="fecha_inicio"

>





<label>
Fecha Fin
</label>


<input

type="date"

name="fecha_fin"

>





<label>
Cargo Activo
</label>


<select name="cargo_activo">


<option value="1">
Activo
</option>


<option value="0">
Histórico
</option>


</select>





<label>
Motivo Baja
</label>


<textarea

name="motivo"

></textarea>





<button>

Registrar

</button>




</form>





<footer>


© 2026 iTECH Contrataciones.
All rights reserved.

<br>

Contacto:
info@itech.com


</footer>




</div>



</body>


</html>