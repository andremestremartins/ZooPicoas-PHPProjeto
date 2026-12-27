<?php
$tituloPagina = "Bilhetes | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Comprar bilhetes</h1>
            <p>Escolhe a data e a quantidade de bilhetes para a tua visita ao ZooPicoas.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaDuasColunas">
                <form id="FormularioBilhetes" class="CartaoInfo FormularioSimples">
                    <h3>Seleciona os bilhetes</h3>

                    <div class="CampoFormulario">
                        <label for="DataVisita">Data da visita</label>
                        <input id="DataVisita" type="date" required>
                    </div>

                    <div>
                        <div class="LinhaBilhete">
                            <div>
                                <strong>Adulto (13 – 64 anos)</strong>
                                <p style="margin-top: 2px; font-size: 14px;">18,00 €</p>
                            </div>
                            <input class="QuantidadeBilhete" type="number" min="0" max="20" value="1" data-preco="18">
                        </div>

                        <div class="LinhaBilhete">
                            <div>
                                <strong>Criança (3 – 12 anos)</strong>
                                <p style="margin-top: 2px; font-size: 14px;">12,00 €</p>
                            </div>
                            <input class="QuantidadeBilhete" type="number" min="0" max="20" value="0" data-preco="12">
                        </div>

                        <div class="LinhaBilhete">
                            <div>
                                <strong>Sénior (65+ anos)</strong>
                                <p style="margin-top: 2px; font-size: 14px;">14,00 €</p>
                            </div>
                            <input class="QuantidadeBilhete" type="number" min="0" max="20" value="0" data-preco="14">
                        </div>
                    </div>

                    <div class="TotalBilhetes">
                        <span>Total</span>
                        <span id="ValorTotalBilhetes">18,00 €</span>
                    </div>

                    <button type="submit" class="button button-primary" style="border: 0;">Confirmar reserva</button>
                    <div id="ConfirmacaoBilhetes" class="MensagemConfirmacao">Reserva simulada com sucesso! Apresenta o teu comprovativo na entrada.</div>
                </form>

                <div class="CartaoInfo">
                    <h3>Informações úteis</h3>
                    <div class="ListaSimples" style="margin-top: 16px;">
                        <div class="LinhaLista">
                            <strong>Menores de 3 anos</strong>
                            <span>Entrada gratuita</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Validade</strong>
                            <span>Válido para o dia selecionado</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Horário de entrada</strong>
                            <span>Das 10:00 às 17:00</span>
                        </div>
                    </div>
                    <p style="margin-top: 20px;">Queres consultar todos os tarifários e descontos? <a href="precos.php" style="color: var(--primary); font-weight: 600;">Ver tabela de preços</a>.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
const CamposQuantidade = document.querySelectorAll('.QuantidadeBilhete');
const TextoTotal = document.getElementById('ValorTotalBilhetes');

function AtualizarTotal() {
    let ValorTotal = 0;
    CamposQuantidade.forEach((Campo) => {
        const Quantidade = Math.max(0, parseInt(Campo.value, 10) || 0);
        ValorTotal += Quantidade * parseFloat(Campo.dataset.preco);
    });
    TextoTotal.textContent = ValorTotal.toFixed(2).replace('.', ',') + ' €';
}

CamposQuantidade.forEach((Campo) => Campo.addEventListener('input', AtualizarTotal));

document.getElementById('FormularioBilhetes').addEventListener('submit', function (evento) {
    evento.preventDefault();
    document.getElementById('ConfirmacaoBilhetes').classList.add('Visivel');
});
</script>

<?php
require_once "includes/end.php";
?>
