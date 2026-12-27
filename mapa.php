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
                <article class="ZonaMapa">
                    <span class="EtiquetaZona">Zona A</span>
                    <h3>Mamíferos</h3>
                    <p>Leões, pandas gigantes, tigres e primatas em habitats amplos junto à entrada norte.</p>
                </article>

                <article class="ZonaMapa">
                    <span class="EtiquetaZona">Zona B</span>
                    <h3>Aves</h3>
                    <p>Viveiro tropical com araras, papagaios, flamingos e aves de rapina.</p>
                </article>

                <article class="ZonaMapa">
                    <span class="EtiquetaZona">Zona C</span>
                    <h3>Répteis</h3>
                    <p>Terrários climatizados com camaleões, iguanas, tartarugas e serpentes.</p>
                </article>

                <article class="ZonaMapa">
                    <span class="EtiquetaZona">Zona D</span>
                    <h3>Anfíbios e Outros</h3>
                    <p>Lagos e zonas húmidas dedicadas a sapos, rãs, axolotes e pequenas espécies aquáticas.</p>
                </article>
            </div>

            <div class="ServicosParque">
                <span class="EtiquetaServico"><i class="fa-solid fa-ticket"></i> Bilheteira (Entrada Sul)</span>
                <span class="EtiquetaServico"><i class="fa-solid fa-utensils"></i> Cafetaria e Merendas</span>
                <span class="EtiquetaServico"><i class="fa-solid fa-restroom"></i> Casas de Banho (Todas as Zonas)</span>
                <span class="EtiquetaServico"><i class="fa-solid fa-kit-medical"></i> Primeiros Socorros (Zona Central)</span>
                <span class="EtiquetaServico"><i class="fa-solid fa-bag-shopping"></i> Loja de Recordações</span>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
