
<?php

/*=============================================
Mostrar errores
=============================================*/


ini_set('display_errors', 1);
ini_set("log_errors", 1);
ini_set("error_log",  "D:/xampp/htdocs/tienda/web/php_error_log");

/*=============================================
Requerimientos
=============================================*/
require_once 'controllers/controller.template.php';

//instanciar la clase TemplateController

$index = new TemplateController(); // --> Crea una instancia de la clase
$index->index(); // -->Ejecuta el metodo de la clase
