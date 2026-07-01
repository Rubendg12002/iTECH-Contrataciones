<?php


class Firma{


    private static $privada = 
    __DIR__ . "/clave_privada.pem";



    private static $publica = 
    __DIR__ . "/clave_publica.pem";




    public static function generar($datos){



        $clavePrivada = openssl_pkey_get_private(

            file_get_contents(self::$privada)

        );



        openssl_sign(

            $datos,

            $firma,

            $clavePrivada,

            OPENSSL_ALGO_SHA256

        );



        return base64_encode($firma);



    }







    public static function verificar($datos,$firma){



        $clavePublica = openssl_pkey_get_public(

            file_get_contents(self::$publica)

        );



        $resultado = openssl_verify(

            $datos,

            base64_decode($firma),

            $clavePublica,

            OPENSSL_ALGO_SHA256

        );



        return $resultado === 1;



    }



}



?>