<?php


require_once "../app/config/Conexion.php";


$conexion = Conexion::conectar();



$colaboradores = $conexion->query(

"SELECT id_colaborador,nombre,apellido 
FROM colaboradores"

)->fetchAll(PDO::FETCH_ASSOC);




$ocupaciones = $conexion->query(

"SELECT * FROM cat_ocupaciones"

)->fetchAll(PDO::FETCH_ASSOC);





$planillas = $conexion->query(

"SELECT * FROM cat_planilla"

)->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html>

<head>

<title>
Promoción Laboral
</title>


<link rel="stylesheet" href="../assets/style.css">


</head>


<body>


<div class="contenedor">


<h1>
Nueva Promoción
</h1>



<form method="POST" action="../app/controllers/PromocionController.php">



<label>
Colaborador
</label>


<select name="id_colaborador">


<?php foreach($colaboradores as $c){ ?>


<option value="<?= $c["id_colaborador"] ?>">


<?= $c["nombre"]." ".$c["apellido"] ?>


</option>


<?php } ?>


</select>





<label>
Nuevo Cargo
</label>


<select name="id_ocupacion">


<?php foreach($ocupaciones as $o){ ?>


<option value="<?= $o["id_ocupacion"] ?>">


<?= $o["nombre"] ?>


</option>


<?php } ?>


</select>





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
Nuevo Salario
</label>


<input

type="number"

name="salario"

step="0.01"

required

>





<label>
Fecha inicio nuevo cargo
</label>


<input

type="date"

name="fecha_inicio"

required

>





<label>
Motivo de promoción
</label>


<textarea name="motivo"></textarea>





<button>

Promover

</button>



</form>



</div>


</body>

</html>