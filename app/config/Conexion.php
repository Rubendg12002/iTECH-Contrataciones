<?php


class Conexion{


    private static $conexion;



    public static function conectar(){


        if(self::$conexion == null){


            try{


                self::$conexion = new PDO(

                    "mysql:host=localhost;dbname=itech_contrataciones;charset=utf8",

                    "root",

                    ""

                );



                self::$conexion->setAttribute(

                    PDO::ATTR_ERRMODE,

                    PDO::ERRMODE_EXCEPTION

                );



            }catch(PDOException $e){


                echo "Error de conexión: ".$e->getMessage();


            }



        }


        return self::$conexion;



    }



}


?>