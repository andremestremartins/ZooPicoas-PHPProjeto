<?php
$tituloPagina = "Contactos | ZooPicoas";
$estilosPagina = ["paginas.css"];

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Contactos</h1>
            <p>Tens alguma dúvida sobre bilhetes, visitas escolares ou horários? Fala connosco.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="GrelhaDuasColunas">
                <div class="CartaoInfo">
                    <h3>Informações diretas</h3>
                    <p>A nossa equipa responde de segunda a domingo, das 10:00 às 18:00.</p>

                    <div class="ListaSimples" style="margin-top: 24px;">
                        <div class="LinhaLista">
                            <strong>Telefone</strong>
                            <span>+351 210 000 000</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Email</strong>
                            <span>geral@zoopicoas.pt</span>
                        </div>
                        <div class="LinhaLista">
                            <strong>Morada</strong>
                            <span>Av. Fontes Pereira de Melo, Picoas, Lisboa</span>
                        </div>
                    </div>
                </div>

                <div class="CartaoInfo">
                    <h3>Envia-nos uma mensagem</h3>
                    <form id="FormularioContacto" class="FormularioSimples" style="margin-top: 18px;">
                        <div class="CampoFormulario">
                            <label for="NomeContacto">Nome</label>
                            <input id="NomeContacto" type="text" placeholder="O teu nome" required>
                        </div>
                        <div class="CampoFormulario">
                            <label for="EmailContacto">Email</label>
                            <input id="EmailContacto" type="email" placeholder="o.teu@email.pt" required>
                        </div>
                        <div class="CampoFormulario">
                            <label for="MensagemContacto">Mensagem</label>
                            <textarea id="MensagemContacto" rows="4" placeholder="Escreve a tua questão..." required></textarea>
                        </div>
                        <button type="submit" class="button button-primary" style="border: 0;">Enviar mensagem</button>
                        <div id="ConfirmacaoContacto" class="MensagemConfirmacao">Mensagem enviada com sucesso. Obrigado pelo contacto!</div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.getElementById('FormularioContacto').addEventListener('submit', function (evento) {
    evento.preventDefault();
    document.getElementById('ConfirmacaoContacto').classList.add('Visivel');
    this.reset();
});
</script>

<?php
require_once "includes/end.php";
?>
