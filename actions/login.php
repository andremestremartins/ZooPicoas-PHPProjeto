<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    header("Location: ../login.php?error=invalid");
    exit();
}

$stmt = $pdo->prepare(
    "SELECT id, nome, email, palavra_passe FROM utilizadores WHERE email = :email"
);
$stmt->execute([":email" => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["palavra_passe"])) {
    header("Location: ../login.php?error=invalid");
    exit();
}

session_regenerate_id(true);
$_SESSION["user_id"] = $user["id"];
$_SESSION["name"] = $user["nome"];
$_SESSION["email"] = $user["email"];

header("Location: ../index.php");
exit();
