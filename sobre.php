<?php
$tituloPagina = "Sobre o Zoo | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Sobre o ZooPicoas</h1>
            <p>Um espaço no coração de Lisboa dedicado à descoberta da vida selvagem, à educação ambiental e à conservação das espécies.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaTresColunas">
                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-paw"></i></div>
                    <h3>A nossa missão</h3>
                    <p>Aproximar os visitantes da natureza, promovendo o respeito pelos animais e a proteção dos habitats naturais.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h3>Educação ambiental</h3>
                    <p>Recebemos escolas e famílias durante todo o ano com visitas guiadas e atividades educativas ao ar livre.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Espaços naturais</h3>
                    <p>Habitats pensados para o bem-estar animal, com zonas verdes amplas, sombra natural e áreas de descanso.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="SecaoPagina SecaoPaginaClara">
        <div class="PaginaContainer">
            <div class="TituloSecao">
                <h2>O parque em números</h2>
                <p>Alguns dados simples sobre o nosso dia a dia.</p>
            </div>

            <div class="ListaSimples">
                <div class="LinhaLista">
                    <strong>Espécies residentes</strong>
                    <span>Mais de 120 espécies de quatro classes animais</span>
                </div>
                <div class="LinhaLista">
                    <strong>Localização</strong>
                    <span>Picoas, Lisboa — acesso fácil de metro e autocarro</span>
                </div>
                <div class="LinhaLista">
                    <strong>Horário</strong>
                    <span>Aberto todos os dias, das 10:00 às 18:00</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
