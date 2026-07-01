<?php


require_once "../app/config/Conexion.php";

require_once "../security/firma.php";



$conexion = Conexion::conectar();




$sql = "


SELECT


c.identidad,

c.nombre,

c.apellido,

c.correo,

c.celular,


p.nombre AS puesto,


pl.nombre AS planilla,


pr.salario,


pr.fecha_inicio,


pr.fecha_fin,


pr.cargo_activo,


pr.firma


FROM colaboradores c



INNER JOIN perfiles_laborales pr


ON c.id_colaborador = pr.id_colaborador




INNER JOIN cat_ocupaciones p


ON pr.id_ocupacion = p.id_ocupacion




INNER JOIN cat_planilla pl


ON pr.id_planilla = pl.id_planilla



";





$stmt = $conexion->prepare($sql);


$stmt->execute();



$datos = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>

<html>


<head>

<title>
Reporte Colaboradores
</title>


<link rel="stylesheet" href="../assets/style.css">


</head>



<body>



<div class="contenedor">



<h1>
Reporte Historial Laboral
</h1>



<table border="1">



<tr>


<th>
Identidad
</th>


<th>
Nombre
</th>


<th>
Correo
</th>


<th>
Puesto
</th>


<th>
Planilla
</th>


<th>
Salario
</th>


<th>
Inicio
</th>


<th>
Fin
</th>


<th>
Estado
</th>


</tr>





<?php foreach($datos as $d){ ?>



<tr>



<td>

<?= $d["identidad"] ?>

</td>



<td>

<?= $d["nombre"]." ".$d["apellido"] ?>

</td>




<td>

<?= $d["correo"] ?>

</td>



<td>

<?= $d["puesto"] ?>

</td>



<td>

<?= $d["planilla"] ?>

</td>



<td>

$<?= $d["salario"] ?>

</td>




<td>

<?= $d["fecha_inicio"] ?>

</td>




<td>

<?= $d["fecha_fin"] ?>

</td>




<td>


<?php



$cadena =


$d["salario"] .

$d["id_planilla"] .

$d["id_ocupacion"] .

$d["fecha_inicio"] .

$d["identidad"];




if(Firma::verificar(

$cadena,

$d["firma"]

)){



echo "

<span style='color:green'>

🟢 Datos íntegros

</span>

";



}else{



echo "

<span style='color:red'>

🔴 Datos alterados

</span>

";



}



?>



</td>



</tr>



<?php } ?>



</table>



</div>


</body>


</html>