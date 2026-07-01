<?php


class Sanitizacion{


    public static function limpiar($dato){


        return htmlspecialchars(

            strip_tags(

                trim($dato)

            )

        );


    }





    public static function titulo($texto){


        return ucwords(

            strtolower($texto)

        );


    }


}

?>