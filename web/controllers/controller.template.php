
<?php
class TemplateController
{

    //LLamar al index.php 
    public function index()
    {
        include 'views/template.php';
    }

    /*=============================================
        Ruta principal o dominio de sitio
    =============================================*/
    static public function path()
    {
        if (!empty($_SERVER["HTTPS"]) && ("on" == $_SERVER['HTTPS'])) {
            //Cuando tenga un sertificado de seguridad
            return "https://" . $_SERVER["SERVER_NAME"] . "/";
        } else {
            //Cuando no tengo certificado
            return "http://" . $_SERVER["SERVER_NAME"] . "/";
        }
    }
}
