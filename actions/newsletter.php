<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../includes/functions.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== "POST" && $method !== "DELETE") {
    header("Location: ../index.php");
    exit();
}

$email = trim($_POST["email"]);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../index.php?newsletter=invalid#newsletter");
    exit();
}

switch ($method) {
    case 'POST':
        $checkEmail = $pdo->prepare("SELECT id FROM newsletter WHERE email = :email");
        $checkEmail->execute([":email" => $email]);
        if ($checkEmail->fetch()) {
            header("Location: ../index.php?newsletter=exists#newsletter");
            exit();
        }

        insert($pdo, "INSERT INTO newsletter(email) VALUES(:email)", [":email" => $email]);
        header("Location: ../index.php?newsletter=ok#newsletter");
        exit();
        break;
    case "DELETE":
        $checkEmail = $pdo->prepare("SELECT id FROM newsletter WHERE email = :email");
        $checkEmail->execute([":email" => $email]);
        if ($checkEmail->fetch()) {
            delete($pdo, "DELETE FROM newsletter WHERE email = ?", [$email]);
            header("Location: ../index.php?newsletter=removed#newsletter");
            exit();
        }

        header("Location: ../index.php?newsletter=notfound#newsletter");
        exit();
        break;
    default:
        header("Location: ../index.php");
        exit();
        break;
}
