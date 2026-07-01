<?php


require_once "../models/Colaborador.php";

require_once "../validators/Validation.php";

require_once "../validators/Sanitizacion.php";

require_once "../../security/firma.php";




if($_POST){



$datos=[];



// =======================
// DATOS COLABORADOR
// =======================



$datos["identidad"] =

Sanitizacion::limpiar(

$_POST["identidad"]

);



$datos["nombre"] =

Sanitizacion::titulo(

$_POST["nombre"]

);



$datos["apellido"] =

Sanitizacion::titulo(

$_POST["apellido"]

);



$datos["edad"] =

$_POST["edad"];




$datos["tipo_sangre"] =

$_POST["tipo_sangre"];




$datos["sexo"] =

$_POST["sexo"];





$datos["nacionalidad"] =

Sanitizacion::titulo(

$_POST["nacionalidad"]

);





$datos["ruta"] =

$_POST["ruta"];





$datos["correo"] =

Sanitizacion::limpiar(

$_POST["correo"]

);





$datos["celular"] =

Sanitizacion::limpiar(

$_POST["celular"]

);







// =======================
// PERFIL LABORAL
// =======================



$datos["id_planilla"] =

$_POST["id_planilla"];




$datos["id_ocupacion"] =

$_POST["id_ocupacion"];




$datos["salario"] =

$_POST["salario"];




$datos["fecha_inicio"] =

$_POST["fecha_inicio"];




$datos["fecha_fin"] =

$_POST["fecha_fin"];



// Si tiene fecha fin,
// ya no está activo


if(!empty($datos["fecha_fin"])){


$datos["cargo_activo"]=0;


}else{


$datos["cargo_activo"]=1;


}






$datos["motivo"] =

Sanitizacion::limpiar(

$_POST["motivo"]

);







// =======================
// FIRMA OPENSSL
// DATOS SENSIBLES
// =======================


$cadenaFirma =

$datos["salario"] .

$datos["id_planilla"] .

$datos["id_ocupacion"] .

$datos["fecha_inicio"] .

$datos["identidad"];




$datos["firma"] =

Firma::generar(

$cadenaFirma

);







// =======================
// VALIDACIONES
// =======================



if(!Validation::correo(

$datos["correo"]

)){


die("Correo inválido");


}



if(!Validation::celular(

$datos["celular"]

)){


die("Celular inválido");


}







// =======================
// GUARDAR
// =======================



$modelo = new Colaborador();




if($modelo->registrar($datos)){



echo "

Registro guardado correctamente

";



}else{


echo "Error al guardar";


}



}



?>