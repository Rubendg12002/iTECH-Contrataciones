<?php


require_once "../config/Conexion.php";



class Colaborador{


    private $conexion;



    public function __construct(){


        $this->conexion = Conexion::conectar();


    }




    public function registrar($datos){


        try{


            $this->conexion->beginTransaction();





            // ==========================
            // GUARDAR COLABORADOR
            // ==========================



            $sql = "

            INSERT INTO colaboradores

            (

            identidad,

            nombre,

            apellido,

            edad,

            tipo_sangre,

            sexo,

            nacionalidad,

            ruta,

            correo,

            celular,

            empleado_activo

            )


            VALUES


            (

            :identidad,

            :nombre,

            :apellido,

            :edad,

            :tipo_sangre,

            :sexo,

            :nacionalidad,

            :ruta,

            :correo,

            :celular,

            :empleado_activo

            )

            ";



            $stmt = $this->conexion->prepare($sql);



            $stmt->execute([



                ":identidad"=>$datos["identidad"],

                ":nombre"=>$datos["nombre"],

                ":apellido"=>$datos["apellido"],

                ":edad"=>$datos["edad"],

                ":tipo_sangre"=>$datos["tipo_sangre"],

                ":sexo"=>$datos["sexo"],

                ":nacionalidad"=>$datos["nacionalidad"],

                ":ruta"=>$datos["ruta"],

                ":correo"=>$datos["correo"],

                ":celular"=>$datos["celular"],

                ":empleado_activo"=>1


            ]);





            // ID DEL COLABORADOR CREADO


            $id_colaborador = 

            $this->conexion->lastInsertId();







            // ==========================
            // GUARDAR PERFIL LABORAL
            // ==========================



            $sqlPerfil = "


            INSERT INTO perfiles_laborales


            (

            id_colaborador,

            id_planilla,

            id_ocupacion,

            salario,

            fecha_inicio,

            fecha_fin,

            cargo_activo,

            firma,

            motivo

            )


            VALUES


            (

            :id_colaborador,

            :id_planilla,

            :id_ocupacion,

            :salario,

            :fecha_inicio,

            :fecha_fin,

            :cargo_activo,

            :firma,

            :motivo

            )


            ";



            $stmtPerfil = 

            $this->conexion->prepare($sqlPerfil);





            $stmtPerfil->execute([


                ":id_colaborador"=>$id_colaborador,


                ":id_planilla"=>$datos["id_planilla"],


                ":id_ocupacion"=>$datos["id_ocupacion"],


                ":salario"=>$datos["salario"],


                ":fecha_inicio"=>$datos["fecha_inicio"],


                ":fecha_fin"=>$datos["fecha_fin"],


                ":cargo_activo"=>$datos["cargo_activo"],


                ":firma"=>$datos["firma"],


                ":motivo"=>$datos["motivo"]


            ]);






            $this->conexion->commit();



            return true;





        }catch(Exception $e){



            $this->conexion->rollBack();


            echo $e->getMessage();


            return false;


        }





    }




public function promocionar($datos){


try{


$this->conexion->beginTransaction();



// 1. Desactivar cargo anterior


$sql="

UPDATE perfiles_laborales

SET

cargo_activo = 0,

fecha_fin = :fecha_fin


WHERE id_colaborador = :id_colaborador


AND cargo_activo = 1


";



$stmt=$this->conexion->prepare($sql);



$stmt->execute([


":fecha_fin"=>$datos["fecha_inicio"],


":id_colaborador"=>$datos["id_colaborador"]


]);





// 2. Crear nuevo cargo



$sqlNuevo="


INSERT INTO perfiles_laborales


(

id_colaborador,

id_planilla,

id_ocupacion,

salario,

fecha_inicio,

cargo_activo,

firma,

motivo

)


VALUES


(

:id_colaborador,

:id_planilla,

:id_ocupacion,

:id_salario,

:fecha_inicio,

1,

:firma,

:motivo

)


";




$stmtNuevo=$this->conexion->prepare($sqlNuevo);



$stmtNuevo->execute([


":id_colaborador"=>$datos["id_colaborador"],


":id_planilla"=>$datos["id_planilla"],


":id_ocupacion"=>$datos["id_ocupacion"],


":id_salario"=>$datos["salario"],


":fecha_inicio"=>$datos["fecha_inicio"],


":firma"=>$datos["firma"],


":motivo"=>$datos["motivo"]


]);





$this->conexion->commit();



return true;



}catch(Exception $e){


$this->conexion->rollBack();


echo $e->getMessage();


return false;


}



}
}

?>