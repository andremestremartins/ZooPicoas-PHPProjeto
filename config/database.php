<?php 

if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    die('Acesso negado');
}

$host = "localhost";
$dbname = "zoo_picoas_db";
$username = "root";
$password = "123";

$base_url = "http://localhost/PHP/LOGIN";

$timezone = "Europe/Lisbon";

$enviorement = "devolopment";

date_default_timezone_set($timezone);

if ($enviorement === 'development') { 
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
else{
    error_reporting(0);
    ini_set('display_errors', 0);
}


$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}




?>