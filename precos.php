<?php
$tituloPagina = "Preços | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Preços</h1>
            <p>Consulta os valores dos bilhetes individuais, familiares e descontos disponíveis.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaTresColunas">
                <article class="CartaoInfo CartaoPreco">
                    <div>
                        <h3>Criança</h3>
                        <p>Dos 3 aos 12 anos. Menores de 3 anos têm entrada gratuita.</p>
                        <div class="ValorPreco">12,00 €</div>
                    </div>
                    <a href="bilhetes.php" class="button button-dark">Comprar bilhete</a>
                </article>

                <article class="CartaoInfo CartaoPreco Destaque">
                    <div>
                        <h3>Adulto</h3>
                        <p>Dos 13 aos 64 anos. Acesso completo a todas as zonas do zoo.</p>
                        <div class="ValorPreco">18,00 €</div>
                    </div>
                    <a href="bilhetes.php" class="button button-primary">Comprar bilhete</a>
                </article>

                <article class="CartaoInfo CartaoPreco">
                    <div>
                        <h3>Sénior</h3>
                        <p>A partir dos 65 anos, mediante apresentação de documento.</p>
                        <div class="ValorPreco">14,00 €</div>
                    </div>
                    <a href="bilhetes.php" class="button button-dark">Comprar bilhete</a>
                </article>
            </div>
        </div>
    </section>

    <section class="SecaoPagina SecaoPaginaClara">
        <div class="PaginaContainer">
            <div class="TituloSecao">
                <h2>Outros tarifários</h2>
                <p>Opções para famílias e grupos escolares.</p>
            </div>

            <div class="ListaSimples">
                <div class="LinhaLista">
                    <strong>Pack Família (2 Adultos + 2 Crianças)</strong>
                    <span>52,00 €</span>
                </div>
                <div class="LinhaLista">
                    <strong>Grupos Escolares (por aluno)</strong>
                    <span>9,50 €</span>
                </div>
                <div class="LinhaLista">
                    <strong>Menores de 3 anos</strong>
                    <span>Gratuito</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
