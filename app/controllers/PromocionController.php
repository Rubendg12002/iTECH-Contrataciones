<?php


require_once "../models/Colaborador.php";

require_once "../validators/Sanitizacion.php";

require_once "../../security/firma.php";



if($_POST){



$datos=[];



$datos["id_colaborador"] = $_POST["id_colaborador"];



$datos["id_planilla"] = $_POST["id_planilla"];



$datos["id_ocupacion"] = $_POST["id_ocupacion"];



$datos["salario"] = $_POST["salario"];



$datos["fecha_inicio"] = $_POST["fecha_inicio"];



$datos["motivo"] = Sanitizacion::limpiar(

$_POST["motivo"]

);




// Firma temporal
// después la ajustamos al punto exacto de la rúbrica


$cadena =

$datos["salario"] .

$datos["id_colaborador"] .

$datos["id_planilla"] .

$datos["id_ocupacion"] .

$datos["fecha_inicio"];



$datos["firma"] = Firma::generar($cadena);





$modelo = new Colaborador();



if($modelo->promocionar($datos)){


echo "Promoción realizada correctamente";


}else{


echo "Error";


}



}



?>