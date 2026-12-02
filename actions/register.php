<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit();
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (
    $name === ""
    || strlen($name) > 100
    || $email === ""
    || strlen($email) > 150
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || $password === ""
) {
    header("Location: ../register.php?error=invalid");
    exit();
}

$checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$checkEmail->execute([":email" => $email]);
if ($checkEmail->fetch()) {
    header("Location: ../register.php?error=email");
    exit();
}

$stmt = $pdo->prepare(
    "INSERT INTO users (name, email, password, role)
     VALUES (:name, :email, :password, 'user')"
);
$stmt->execute([
    ":name" => $name,
    ":email" => $email,
    ":password" => password_hash($password, PASSWORD_DEFAULT),
]);

session_regenerate_id(true);
$_SESSION["user_id"] = $pdo->lastInsertId();
$_SESSION["name"] = $name;
$_SESSION["email"] = $email;

header("Location: ../index.php");
exit();
