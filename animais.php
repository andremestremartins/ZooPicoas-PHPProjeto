<?php
$pageTitle = "Animais | ZooPicoas";
$pageStyles = ["animais.css"];

require_once "includes/header.php";
?>
<main>
    <section class="animals-hero">
        <div class="animals-hero-inner">
            <h1>Descobre os nossos animais.</h1>
            <p class="animals-hero-text">Explora as diferentes classes do reino animal e conhece as espécies extraordinárias que vivem no nosso zoo.</p>
        </div>
    </section>

    <section class="classes-section">
        <div class="classes-heading">
            <h2>Quatro mundos para descobrir</h2>
        </div>

        <div class="classes-grid">
            <article class="classeContainer classe-mamiferos">
                <div class="classe-info">
                    <div>
                        <h2>Mamíferos</h2>
                        <p>Tigres, leões, pandas e outras espécies fascinantes dos cinco continentes.</p>
                    </div>
                    <a href="especies.php?especie=mamiferos" class="classe-cta">Explorar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <img src="./assets/images/animais/TigreMamiferoDIV.png" class="tigre" alt="Mamíferos">
            </article>

            <article class="classeContainer classe-aves"> 
                <div class="classe-info">
                    <div>
                        <h2>Aves</h2>
                        <p>Cores vibrantes, cantos únicos e aves exóticas em habitats amplos.</p>
                    </div>
                    <a href="especies.php?especie=aves" class="classe-cta">Explorar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <img src="./assets/images/animais/PapagaioAveDIV.png" class="papagaio" alt="Aves">
            </article>

            <article class="classeContainer classe-repteis">
                <div class="classe-info">
                    <div>
                        <h2>Répteis</h2>
                        <p>Mestres da camuflagem e sobrevivência adaptados aos climas mais extremos.</p>
                    </div>
                    <a href="especies.php?especie=repteis" class="classe-cta">Explorar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <img src="./assets/images/animais/CamaleaoReptilDIV.png" class="camaleao" alt="Répteis">
            </article>

            <article class="classeContainer classe-anfibios">
                <div class="classe-info">
                    <div>
                        <h2>Anfíbios e Outros</h2>
                        <p>Espécies que vivem entre a água e a terra, essenciais para o equilíbrio natural.</p>
                    </div>
                    <a href="especies.php?especie=anfibios" class="classe-cta">Explorar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <img src="./assets/images/animais/SapoAnfibioDIV.png" class="sapo" alt="Anfíbios e Outros">
            </article>
        </div>
    </section>
</main>
<?php
require_once "includes/end.php";
?>
