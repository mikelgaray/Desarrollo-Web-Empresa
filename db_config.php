<?php
define('DB_SERVER', 'localhost'); 
define('DB_USERNAME', 'u387996216_axionpadel'); 
define('DB_PASSWORD', 'JMDjmd8001'); 
define('DB_NAME', 'u387996216_usuarios'); 


$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);


if($mysqli === false){
   
    die("ERROR: No se pudo conectar a la base de datos.");
}


$mysqli->set_charset("utf8mb4");
?>