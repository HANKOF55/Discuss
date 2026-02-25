<?php

$env = parse_ini_file(__DIR__ . "/../.env");

if ($env === false) {

    die("Missing or unreadable .env file");
}

define("DB_HOST", $env["DB_HOST"]);
define("DB_NAME", $env["DB_NAME"]);
define("DB_PASS", $env["DB_PASS"]);
define("DB_USER", $env["DB_USER"]);


$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn -> connect_error){
    die("not connected with DB". $conn->connect_error);
}

// echo "database connected";

?>
