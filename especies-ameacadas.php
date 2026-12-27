<?php
$tituloPagina = "Espécies ameaçadas | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Espécies ameaçadas</h1>
            <p>Muitas espécies enfrentam o risco de extinção devido à perda de habitat, poluição e alterações climáticas. Conhece algumas delas.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="TituloSecao">
                <h2>Em destaque na conservação</h2>
                <p>Espécies acompanhadas em programas de proteção e sensibilização.</p>
            </div>

            <div class="GrelhaDuasColunas">
                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-paw"></i></div>
                    <h3>Lince-ibérico</h3>
                    <p>Considerado um dos felinos mais ameaçados da Europa. A recuperação dos seus habitats e a proteção da fauna local têm sido essenciais para o aumento da população.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Panda-gigante</h3>
                    <p>Nativo das florestas de bambu da China, depende da preservação contínua destas áreas para garantir alimentação e abrigo.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-earth-europe"></i></div>
                    <h3>Arara-vermelha</h3>
                    <p>Ameaçada pela desflorestação e pelo tráfico ilegal de animais selvagens. Vive em zonas tropicais e desempenha um papel importante na dispersão de sementes.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-droplet"></i></div>
                    <h3>Axolote</h3>
                    <p>Anfíbio único conhecido pela capacidade de regeneração. Encontra-se em estado crítico devido à poluição e redução das águas doces onde habita.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="SecaoPagina SecaoPaginaClara">
        <div class="PaginaContainer">
            <div class="TituloSecao">
                <h2>Como podemos ajudar</h2>
                <p>Pequenas atitudes fazem diferença na proteção da vida selvagem.</p>
            </div>

            <div class="ListaSimples">
                <div class="LinhaLista">
                    <strong>Respeitar os habitats</strong>
                    <span>Evitar lixo e plásticos na natureza e apoiar áreas protegidas</span>
                </div>
                <div class="LinhaLista">
                    <strong>Consumo responsável</strong>
                    <span>Escolher produtos sustentáveis e nunca adquirir animais exóticos ilegais</span>
                </div>
                <div class="LinhaLista">
                    <strong>Educação e partilha</strong>
                    <span>Conhecer as espécies locais e sensibilizar outras pessoas para a conservação</span>
                </div>
            </div>

            <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                <a href="conservacao.php" class="button button-primary">Ver conservação</a>
                <a href="animais.php" class="button button-dark">Explorar animais</a>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
