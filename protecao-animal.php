<?php
$tituloPagina = "Proteção animal | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Proteção animal</h1>
            <p>O bem-estar físico e emocional de cada animal é a prioridade da nossa equipa.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaTresColunas">
                <div class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-stethoscope"></i></div>
                    <h3>Cuidados veterinários</h3>
                    <p>Acompanhamento clínico diário com medicina preventiva, check-ups regulares e centro veterinário próprio.</p>
                </div>

                <div class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-apple-whole"></i></div>
                    <h3>Nutrição equilibrada</h3>
                    <p>Dietas preparadas à medida para cada espécie, respeitando os ciclos naturais e necessidades nutricionais.</p>
                </div>

                <div class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-shield-heart"></i></div>
                    <h3>Enriquecimento ambiental</h3>
                    <p>Espaços adaptados com estímulos naturais para incentivar comportamentos próprios de cada animal.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
