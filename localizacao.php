<?php
$tituloPagina = "Como chegar | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Como chegar</h1>
            <p>O ZooPicoas fica no centro de Lisboa, com acesso direto por transportes públicos.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaTresColunas">
                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-train-subway"></i></div>
                    <h3>Metro</h3>
                    <p>Estação <strong>Picoas</strong> (Linha Amarela) a 3 minutos a pé, ou <strong>São Sebastião</strong> (Linhas Azul e Vermelha).</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-bus"></i></div>
                    <h3>Autocarro</h3>
                    <p>Linhas Carris <strong>727, 736, 738 e 744</strong> com paragem junto à entrada principal.</p>
                </article>

                <article class="CartaoInfo">
                    <div class="IconeCartao"><i class="fa-solid fa-car"></i></div>
                    <h3>Automóvel</h3>
                    <p>Parque de estacionamento subterrâneo disponível na Avenida Fontes Pereira de Melo.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="SecaoPagina SecaoPaginaClara">
        <div class="PaginaContainer">
            <div class="ListaSimples">
                <div class="LinhaLista">
                    <strong>Morada</strong>
                    <span>Av. Fontes Pereira de Melo, 1050-120 Lisboa</span>
                </div>
                <div class="LinhaLista">
                    <strong>Coordenadas</strong>
                    <span>38.7305° N, 9.1466° W</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
