<?php
$tituloPagina = "Conservação | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Conservação</h1>
            <p>Trabalhamos diariamente para proteger a biodiversidade e apoiar espécies em risco.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaTresColunas">
                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Preservação de habitats</h3>
                    <p>Apoiamos projetos de reflorestação e recuperação de ecossistemas naturais em Portugal e no estrangeiro.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-earth-europe"></i></div>
                    <h3>Programas de reprodução</h3>
                    <p>Participamos em redes europeias para garantir a diversidade genética de espécies ameaçadas.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-seedling"></i></div>
                    <h3>Sustentabilidade</h3>
                    <p>Reduzimos plásticos no parque, reutilizamos água da chuva e compostamos resíduos orgânicos.</p>
                </article>
            </div>

            <div style="margin-top: 32px; display: flex; flex-wrap: wrap; gap: 12px;">
                <a href="especies-ameacadas.php" class="button button-primary">Ver espécies ameaçadas</a>
                <a href="protecao-animal.php" class="button button-dark">Proteção animal</a>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
