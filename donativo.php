<?php
$tituloPagina = "Donativo | ZooPicoas";
$estilosPagina = ["paginas.css", "donativo.css"];

$erroDonativo = "";
$sucessoDonativo = false;
$valorFinal = 0;
$causaEscolhida = "Onde for mais necessário";
$nomeDoador = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nomeDoador = trim($_POST["nome"] ?? "");
    $emailDoador = trim($_POST["email"] ?? "");
    $causaEscolhida = trim($_POST["causa"] ?? "Onde for mais necessário");
    $metodoPagamento = trim($_POST["metodo"] ?? "MB WAY");
    $valorPersonalizado = trim($_POST["valor_outro"] ?? "");
    $valorSelecionado = $_POST["valor"] ?? "";

    $valorFinal = $valorPersonalizado !== "" ? (float) $valorPersonalizado : (float) $valorSelecionado;

    if ($nomeDoador === "" || !filter_var($emailDoador, FILTER_VALIDATE_EMAIL)) {
        $erroDonativo = "Por favor, preenche um nome e um email válidos.";
    } elseif ($valorFinal <= 0) {
        $erroDonativo = "Por favor, escolhe ou indica um valor válido para o donativo.";
    } else {
        $sucessoDonativo = true;
    }
}

require_once "includes/header.php";
?>

<main>
    <section class="CabecalhoHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>
            <h1>Faz um Donativo</h1>
            <p>O teu apoio ajuda a cuidar dos animais, melhorar os habitats e proteger espécies ameaçadas no ZooPicoas.</p>
        </div>
    </section>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <div class="DonativoLayout">
                <div class="CartaoInfo">
                    <h3>Formulário de donativo</h3>
                    <p>Escolhe o valor e a área que queres apoiar.</p>

                    <?php if ($sucessoDonativo): ?>
                        <div class="MensagemConfirmacao Visivel" style="margin-top: 20px;">
                            <i class="fa-solid fa-circle-check"></i>
                            Obrigado, <?= htmlspecialchars($nomeDoador, ENT_QUOTES, "UTF-8"); ?>! O teu donativo de
                            <strong><?= number_format($valorFinal, 2, ",", " "); ?> €</strong>
                            para <strong><?= htmlspecialchars($causaEscolhida, ENT_QUOTES, "UTF-8"); ?></strong>
                            foi registado com sucesso.
                        </div>
                    <?php endif; ?>

                    <?php if ($erroDonativo !== ""): ?>
                        <div class="MensagemErro" style="margin-top: 20px;">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?= htmlspecialchars($erroDonativo, ENT_QUOTES, "UTF-8"); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="donativo.php" class="FormularioSimples" style="margin-top: 22px;">
                        <div class="CampoFormulario">
                            <label>Escolhe um valor</label>
                            <div class="ValoresRapidos">
                                <label class="ValorOpcao">
                                    <input type="radio" name="valor" value="5" checked>
                                    <span>5 €</span>
                                </label>
                                <label class="ValorOpcao">
                                    <input type="radio" name="valor" value="10">
                                    <span>10 €</span>
                                </label>
                                <label class="ValorOpcao">
                                    <input type="radio" name="valor" value="25">
                                    <span>25 €</span>
                                </label>
                                <label class="ValorOpcao">
                                    <input type="radio" name="valor" value="50">
                                    <span>50 €</span>
                                </label>
                            </div>
                        </div>

                        <div class="CampoFormulario">
                            <label for="ValorOutro">Outro valor (€) — opcional</label>
                            <input id="ValorOutro" name="valor_outro" type="number" min="1" step="0.01" placeholder="Ex.: 15">
                        </div>

                        <div class="CampoFormulario">
                            <label for="CausaDonativo">Área de apoio</label>
                            <select id="CausaDonativo" name="causa">
                                <option value="Onde for mais necessário">Onde for mais necessário</option>
                                <option value="Alimentação e bem-estar">Alimentação e bem-estar</option>
                                <option value="Cuidados veterinários">Cuidados veterinários</option>
                                <option value="Conservação de espécies">Conservação de espécies</option>
                            </select>
                        </div>

                        <div class="CampoFormulario">
                            <label for="NomeDonativo">Nome completo</label>
                            <input id="NomeDonativo" name="nome" type="text" placeholder="O teu nome" value="<?= isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                        </div>

                        <div class="CampoFormulario">
                            <label for="EmailDonativo">Email</label>
                            <input id="EmailDonativo" name="email" type="email" placeholder="o.teu@email.pt" value="<?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                        </div>

                        <div class="CampoFormulario">
                            <label for="MetodoDonativo">Método de pagamento</label>
                            <select id="MetodoDonativo" name="metodo">
                                <option value="MB WAY">MB WAY</option>
                                <option value="Cartão de débito/crédito">Cartão de débito/crédito</option>
                                <option value="Transferência bancária">Transferência bancária</option>
                            </select>
                        </div>

                        <div class="CampoFormulario">
                            <label for="MensagemDonativo">Mensagem (opcional)</label>
                            <textarea id="MensagemDonativo" name="mensagem" rows="3" placeholder="Deixa uma nota de apoio à equipa e aos animais..."></textarea>
                        </div>

                        <button type="submit" class="button button-primary" style="border: 0;">
                            <i class="fa-solid fa-heart"></i> Confirmar donativo
                        </button>
                    </form>
                </div>

                <div class="DonativoResumo">
                    <div class="CartaoInfo">
                        <div class="IconeCartao"><i class="fa-solid fa-paw"></i></div>
                        <h3>Como é usado o teu donativo?</h3>
                        <div class="ListaSimples" style="margin-top: 16px;">
                            <div class="LinhaLista">
                                <strong>5 €</strong>
                                <span>Alimenta aves tropicais durante um dia</span>
                            </div>
                            <div class="LinhaLista">
                                <strong>10 €</strong>
                                <span>Materiais de enriquecimento ambiental</span>
                            </div>
                            <div class="LinhaLista">
                                <strong>25 €</strong>
                                <span>Apoio a consultas e exames veterinários</span>
                            </div>
                            <div class="LinhaLista">
                                <strong>50 €</strong>
                                <span>Contribui para projetos de conservação</span>
                            </div>
                        </div>
                    </div>

                    <div class="CartaoInfo">
                        <div class="IconeCartao"><i class="fa-solid fa-shield-heart"></i></div>
                        <h3>Apoio transparente</h3>
                        <p>Todos os donativos revertem integralmente para o bem-estar dos animais e para os programas educativos do ZooPicoas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>
