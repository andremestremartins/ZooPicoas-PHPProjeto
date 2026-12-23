<?php
http_response_code(404);

$pageTitle = "Página não encontrada | ZooPicoas";
$pageStyles = ["404.css"];

require_once "includes/header.php";
?>

<main class="error-page">
    <section class="error-content">
        <div class="error-image">
            <img src="./assets/images/animais/axolote.jpg" alt="Axolote perdido">
        </div>

        <div class="error-text">
            <h1>404</h1>
            <h2>Esta página fugiu do recinto.</h2>
            <p>O endereço que procuras não existe ou foi movido.</p>
            <div class="error-actions">
                <a href="index.php" class="button404">Voltar ao início</a>
                <a href="animais.php" class="button button-ghost">Ver animais</a>
            </div>
        </div>
    </section>
</main>
