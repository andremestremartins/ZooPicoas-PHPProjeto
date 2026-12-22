<?php
require_once __DIR__ . "/config/session.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$errors = [
    "invalid" => "Preenche todos os campos com dados válidos.",
    "email" => "Este email já está registado.",
];
$error = $errors[$_GET["error"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | ZooPicoas</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/auth.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <a class="auth-logo" href="index.php" aria-label="ZooPicoas">
            <img src="./assets/images/logos/logoLaranja.png" alt="Zoo de Picoas">
        </a>
        <h1>Criar conta</h1>
        <p class="auth-description">Cria uma conta para o ZooPicoas.</p>

        <?php if ($error !== ""): ?>
            <p class="auth-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <form class="auth-form" action="actions/register.php" method="POST">
            <label for="name">Nome</label>
            <input id="name" type="text" name="name" maxlength="100" autocomplete="name" required>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" maxlength="150" autocomplete="email" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="new-password" required>

            <button class="button button-primary" type="submit">Criar conta</button>
        </form>

        <p class="auth-switch">Já tens conta? <a href="login.php">Entrar</a></p>
        <a class="auth-home" href="index.php">Voltar ao ZooPicoas</a>
    </main>
</body>
</html>
