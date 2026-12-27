<?php
$tituloPagina = "Horários | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Horários</h1>
            <p>Planeia o teu dia no ZooPicoas. Estamos abertos todos os dias do ano.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaDuasColunas">
                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-regular fa-clock"></i></div>
                    <h3>Horário geral do parque</h3>
                    <div class="ListaSimples" style="margin-top: 16px;">
                        <div class="LinhaLista">
                            <strong>Todos os dias</strong>
                            <span>10:00 – 18:00</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Última entrada</strong>
                            <span>17:00</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Bilheteira</strong>
                            <span>10:00 – 17:00</span>
                        </div>
                    </div>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-calendar-day"></i></div>
                    <h3>Alimentação e apresentações</h3>
                    <div class="ListaSimples" style="margin-top: 16px;">
                        <div class="LinhaLista">
                            <strong>Leões e Tigres</strong>
                            <span>11:30</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Aves Tropicais</strong>
                            <span>14:30</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Répteis e Anfíbios</strong>
                            <span>16:00</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
