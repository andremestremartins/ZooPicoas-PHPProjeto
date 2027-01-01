<?php
$pageTitle = "ZooPicoas";
$pageStyles = ["home.css"];

require_once "includes/header.php";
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

    <section id="servicos" class="home-section">
        <div class="container">
            <div class="section-top">
                <h2>Os Nossos Serviços</h2>
            </div>

            <div class="featured-grid">
                <div class="service-item" id="s1">
                    <div class="service-content">
                        <h3>Restauração</h3>
                        <p>Refeições rápidas, bebidas e zonas de piquenique com sombra ao longo do parque.</p>
                        <a href="mapa.php" class="service-btn">Saber mais</a>
                    </div>
                    <div class="service-image">
                        <img src="./assets/images/home/Restauração.png" alt="Cafetaria e merendas">
                    </div>
                </div>

                <div class="service-item" id="s2">
                    <div class="service-content">
                        <h3>Loja de recordações</h3>
                        <p>Peluches, livros educativos e lembranças inspiradas nos animais do ZooPicoas.</p>
                        <a href="mapa.php" class="service-btn">Saber mais</a>
                    </div>
                    <div class="service-image">
                        <img src="./assets/images/home/LojaRecordações.png" alt="Loja de recordações">
                    </div>
                </div>

                <div class="service-item" id="s3">
                    <div class="service-content">
                        <h3>Apoio e bilheteira</h3>
                        <p>Bilheteira na entrada sul, casas de banho em todas as zonas e primeiros socorros.</p>
                        <a href="localizacao.php" class="service-btn">Saber mais</a>
                    </div>
                    <div class="service-image">
                        <img src="./assets/images/home/ApoioBilheteira.png" alt="Apoio e bilheteira">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="donativo" class="donativo-banner">
        <div class="donativo-media">
            <img src="https://images.unsplash.com/photo-1540573133985-87b6da6d54a9?auto=format&fit=crop&w=1400&q=85" alt="Primata no ZooPicoas">
        </div>
        <div class="donativo-painel">
            <span class="donativo-eyebrow">Apoia a nossa missão</span>
            <h2>Cada gesto protege<br><span>a vida selvagem.</span></h2>
            <a href="donativo.php" class="donativo-cta">Fazer donativo</a>
        </div>
    </section>

    <section id="destaques" class="home-section">
        <div class="container">
            <div class="numeros-grid">
                <div class="numero-item">
                    <strong>+120</strong>
                    <span>Espécies no parque</span>
                </div>
                <div class="numero-item">
                    <strong>4</strong>
                    <span>Habitats temáticos</span>
                </div>
                <div class="numero-item">
                    <strong>365</strong>
                    <span>Dias aberto por ano</span>
                </div>
                <div class="numero-item">
                    <strong>+20</strong>
                    <span>Atividades por semana</span>
                </div>
            </div>
        </div>
    </section>

    <section id="semanal" class="home-section home-section-alt">
        <div class="container">
            <div class="section-top">
                <h2>Planeamento Semanal</h2>
                <a href="horarios.php" class="simple-link">Ver horários</a>
            </div>

            <div class="semanal-grid">
                <div class="semanal-card">
                    <span class="semanal-dia">Seg · Ter</span>
                    <h3>Visitas Escolares</h3>
                    <p>Percursos guiados e atividades educativas com os nossos biólogos durante a manhã.</p>
                    <small><i class="fa-regular fa-clock"></i> 10:30 – 13:00</small>
                </div>

                <div class="semanal-card">
                    <span class="semanal-dia">Qua · Qui</span>
                    <h3>Bastidores do Zoo</h3>
                    <p>Conhece como preparamos a alimentação dos grandes felinos e primatas.</p>
                    <small><i class="fa-regular fa-clock"></i> 14:30 – 16:00</small>
                </div>

                <div class="semanal-card">
                    <span class="semanal-dia">Sexta</span>
                    <h3>Tarde Tropical</h3>
                    <p>Apresentação especial de aves tropicais, répteis e anfíbios no aviário.</p>
                    <small><i class="fa-regular fa-clock"></i> 15:00 – 17:00</small>
                </div>

                <div class="semanal-card">
                    <span class="semanal-dia">Sáb · Dom</span>
                    <h3>Fim de Semana em Família</h3>
                    <p>Alimentações comentadas, oficinas infantis e sessões fotográficas no parque.</p>
                    <small><i class="fa-regular fa-clock"></i> 11:00 – 17:30</small>
                </div>
            </div>
        </div>
    </section>

    <section id="newsletter" class="home-section newsletter-section">
        <div class="container">
            <div class="newsletter-box">
                <div class="newsletter-texto">
                    <h2>Subscreve a nossa newsletter</h2>
                    <p>Recebe novidades do zoo, nascimentos de novos animais e eventos especiais.</p>
                </div>
                <form id="FormNewsletter" class="newsletter-form" action="./actions/newsletter.php" method="post">
                    <input type="email" id="EmailNewsletter" placeholder="O teu email..." required name="email">
                    <button type="submit" class="button button-primary">Subscrever</button>
                </form>
                <?php if (isset($_GET["newsletter"])): ?>
                    <?php
                    $mensagensNewsletter = [
                        "ok" => "Obrigado! Foste subscrito na newsletter do ZooPicoas.",
                        "exists" => "Este email já está subscrito na newsletter.",
                        "invalid" => "Por favor, indica um email válido.",
                        "removed" => "Subscrição cancelada com sucesso.",
                        "notfound" => "Esse email não foi encontrado na newsletter.",
                    ];
                    $estadoNewsletter = $_GET["newsletter"];
                    ?>
                    <?php if (isset($mensagensNewsletter[$estadoNewsletter])): ?>
                        <p id="MsgNewsletter" class="newsletter-ok visivel"><?= htmlspecialchars($mensagensNewsletter[$estadoNewsletter], ENT_QUOTES, "UTF-8"); ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/chatbot.php";
require_once "includes/end.php";
?>
