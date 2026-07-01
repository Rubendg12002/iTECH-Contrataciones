<?php


require '../vendor/autoload.php';


require_once "../app/config/Conexion.php";


use PhpOffice\PhpSpreadsheet\Spreadsheet;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



$conexion = Conexion::conectar();



$sql="


SELECT


c.identidad,


c.nombre,


c.apellido,


c.correo,


c.celular,


o.nombre AS puesto,


p.nombre AS planilla,


pr.salario,


pr.fecha_inicio,


pr.fecha_fin,


pr.cargo_activo



FROM colaboradores c



INNER JOIN perfiles_laborales pr


ON c.id_colaborador = pr.id_colaborador




INNER JOIN cat_ocupaciones o


ON pr.id_ocupacion = o.id_ocupacion




INNER JOIN cat_planilla p


ON pr.id_planilla = p.id_planilla



";



$stmt=$conexion->prepare($sql);


$stmt->execute();



$datos=$stmt->fetchAll(PDO::FETCH_ASSOC);





$excel = new Spreadsheet();



$hoja=$excel->getActiveSheet();



$hoja->setTitle("Colaboradores");




// ENCABEZADOS


$columnas=[

"A"=>"Identidad",

"B"=>"Nombre",

"C"=>"Apellido",

"D"=>"Correo",

"E"=>"Celular",

"F"=>"Puesto",

"G"=>"Planilla",

"H"=>"Salario",

"I"=>"Fecha Inicio",

"J"=>"Fecha Fin",

"K"=>"Activo"

];



foreach($columnas as $col=>$titulo){


$hoja->setCellValue(

$col."1",

$titulo

);


}






$fila=2;



foreach($datos as $d){



$hoja->setCellValue("A".$fila,$d["identidad"]);

$hoja->setCellValue("B".$fila,$d["nombre"]);

$hoja->setCellValue("C".$fila,$d["apellido"]);

$hoja->setCellValue("D".$fila,$d["correo"]);

$hoja->setCellValue("E".$fila,$d["celular"]);

$hoja->setCellValue("F".$fila,$d["puesto"]);

$hoja->setCellValue("G".$fila,$d["planilla"]);

$hoja->setCellValue("H".$fila,$d["salario"]);

$hoja->setCellValue("I".$fila,$d["fecha_inicio"]);

$hoja->setCellValue("J".$fila,$d["fecha_fin"]);


$estado =

$d["cargo_activo"]==1

?

"Activo"

:

"Histórico";



$hoja->setCellValue(

"K".$fila,

$estado

);



$fila++;


}




$ruta=

__DIR__."/Reporte_Colaboradores.xlsx";



$writer=new Xlsx($excel);


$writer->save($ruta);



echo "Excel generado correctamente";


?>