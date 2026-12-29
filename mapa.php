<?php
$tituloPagina = "Mapa do Zoo | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Mapa do Zoo</h1>
            <p>Orienta-te facilmente pelas quatro zonas principais do parque e descobre onde ficam os serviços de apoio.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="TituloSecao">
                <h2>Zonas do parque</h2>
                <p>O percurso principal é circular e totalmente acessível a carrinhos de bebé e cadeiras de rodas.</p>
            </div>

            <div class="MapaParque">
               <img src="./assets/images/mapa.png" alt="">
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
