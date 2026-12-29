<?php 

require_once "config/database.php";
require_once "includes/functions.php";

$bilhetes = selectAll($pdo, "tipos_bilhete");


?>