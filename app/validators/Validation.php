<?php


class Validation{


    public static function correo($correo){


        return filter_var(

            $correo,

            FILTER_VALIDATE_EMAIL

        );


    }





    public static function celular($celular){


        return preg_match(

            "/^[0-9]{7,15}$/",

            $celular

        );


    }




    public static function requerido($dato){


        return !empty(

            trim($dato)

        );


    }


}

?>