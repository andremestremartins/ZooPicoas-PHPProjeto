<?php
$pageTitle = "ZooPicoas";
$pageStyles = ["home.css"];

require_once "includes/header.php";
require_once "chatbot.php";
?>

<main>
    <section id="hero" class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Zoo de Picoas</h1>
            <p>Aberto todos os dias em Lisboa, das 10:00 às 18:00.</p>
            <div class="hero-actions">
                <a href="bilhetes.php" class="button button-primary">Comprar bilhetes</a>
                <a href="animais.php" class="button button-ghost">Ver animais</a>
            </div>
        </div>
    </section>

    <section id="animaisDestaque" class="home-section">
        <div class="container">
            <div class="section-top">
                <h2>Animais em destaque</h2>
                <a href="animais.php" class="simple-link">Ver todos</a>
            </div>

            <div class="featured-grid">
                <article class="animal-item">
                    <div class="animal-photo">
                        <img src="https://images.unsplash.com/photo-1564349683136-77e08dba1ef7?auto=format&fit=crop&w=1200&q=85" alt="Panda gigante">
                    </div>
                    <div class="animal-meta">
                        <h3>Panda gigante</h3>
                        <p>Mamífero</p>
                    </div>
                </article>

                <article class="animal-item">
                    <div class="animal-photo">
                        <img src="https://images.unsplash.com/photo-1557050543-4d5f4e07ef46?auto=format&fit=crop&w=1200&q=85" alt="Leão">
                    </div>
                    <div class="animal-meta">
                        <h3>Leão</h3>
                        <p>Mamífero</p>
                    </div>
                </article>

                <article class="animal-item">
                    <div class="animal-photo">
                        <img src="https://images.unsplash.com/photo-1557409518-691f9c6b1dc0?auto=format&fit=crop&w=1200&q=85" alt="Arara-vermelha">
                    </div>
                    <div class="animal-meta">
                        <h3>Arara-vermelha</h3>
                        <p>Ave</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="home-section home-section-alt">
        <div class="container">
            <div class="info-split">
                <div class="info-text">
                    <h2>Informações da visita</h2>
                    <p>Tudo o que precisas para planear a ida ao zoo.</p>

                    <dl class="info-list">
                        <div>
                            <dt>Horário</dt>
                            <dd>Todos os dias, 10:00 às 18:00</dd>
                        </div>
                        <div>
                            <dt>Morada</dt>
                            <dd>Picoas, Lisboa</dd>
                        </div>
                        <div>
                            <dt>Bilhetes</dt>
                            <dd><a href="precos.php">Ver preços</a> · <a href="bilhetes.php">Comprar online</a></dd>
                        </div>
                    </dl>

                    <div class="info-links">
                        <a href="mapa.php" class="button button-dark">Mapa do zoo</a>
                        <a href="localizacao.php" class="simple-link">Como chegar</a>
                    </div>
                </div>

                <div class="info-photo">
                    <img src="https://images.unsplash.com/photo-1540573133985-87b6da6d54a9?auto=format&fit=crop&w=1400&q=85" alt="Primata no ZooPicoas">
                </div>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="section-top">
                <h2>Classes de animais</h2>
                <a href="animais.php" class="simple-link">Abrir página</a>
            </div>

            <div class="classes-row">
                <a href="animais.php" class="class-box">
                    <img src="./assets/images/animais/TigreMamiferoDIV.png" alt="Mamíferos">
                    <strong>Mamíferos</strong>
                </a>
                <a href="animais.php" class="class-box">
                    <img src="./assets/images/animais/PapagaioAveDIV.png" alt="Aves">
                    <strong>Aves</strong>
                </a>
                <a href="animais.php" class="class-box">
                    <img src="./assets/images/animais/CamaleaoReptilDIV.png" alt="Répteis">
                    <strong>Répteis</strong>
                </a>
                <a href="animais.php" class="class-box">
                    <img src="./assets/images/animais/SapoAnfibioDIV.png" alt="Anfíbios e Outros">
                    <strong>Anfíbios e Outros</strong>
                </a>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
