<?php
require_once __DIR__ . "/config/session.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$errors = [
    "invalid" => "Utilizador ou password incorretos.",
];
$error = $errors[$_GET["error"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | ZooPicoas</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/auth.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <a class="auth-logo" href="index.php" aria-label="ZooPicoas">
            <img src="./assets/images/logos/logoLaranja.png" alt="Zoo de Picoas">
        </a>
        <h1>Entrar</h1>
        <p class="auth-description">Inicia sessão na tua conta ZooPicoas.</p>

        <?php if ($error !== ""): ?>
            <p class="auth-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <form class="auth-form" action="actions/login.php" method="POST">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" autocomplete="email" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>

            <button class="button button-primary" type="submit">Entrar</button>
        </form>

        <p class="auth-switch">Ainda não tens conta? <a href="register.php">Criar conta</a></p>
        <a class="auth-home" href="index.php">Voltar ao ZooPicoas</a>
    </main>
</body>
</html>
