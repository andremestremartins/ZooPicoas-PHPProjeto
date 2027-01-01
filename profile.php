<?php
require_once "config/session.php";

if (!isset($_SESSION["user_id"], $_GET["id"]) || $_SESSION["user_id"] != $_GET["id"]) {
    header("Location: 404.php");
    exit();
}

$tituloPagina = "Meu Perfil | ZooPicoas";
$estilosPagina = ["paginas.css", "profile.css"];

require_once "includes/header.php";

$nomeUtilizador = $_SESSION["name"];
$emailUtilizador = $_SESSION["email"];

$partesNome = preg_split('/\s+/', trim($nomeUtilizador));
$iniciais = strtoupper(
    mb_substr($partesNome[0] ?? "Z", 0, 1) .
    (isset($partesNome[1]) ? mb_substr($partesNome[1], 0, 1) : "")
);
?>

<main>
    <section class="CabecalhoHero PerfilHero">
        <div class="PaginaContainer">
            <a href="index.php" class="VoltarInicio">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao início
            </a>

            <div class="PerfilCabecalho">
                <div class="PerfilIdentidade">
                    <div class="PerfilAvatar" aria-hidden="true">
                        <?= htmlspecialchars($iniciais, ENT_QUOTES, "UTF-8"); ?>
                    </div>
                    <div class="PerfilInfo">
                        <h1><?= htmlspecialchars($nomeUtilizador, ENT_QUOTES, "UTF-8"); ?></h1>
                        <p class="PerfilSubtitulo">
                            <i class="fa-regular fa-envelope"></i>
                            <?= htmlspecialchars($emailUtilizador, ENT_QUOTES, "UTF-8"); ?>
                        </p>
                    </div>
                </div>

                <div class="PerfilStats">
                    <div class="StatBox">
                        <strong id="StatFavoritos">4</strong>
                        <span>Animais favoritos</span>
                    </div>
                    <div class="StatBox">
                        <strong id="StatBilhetes">2</strong>
                        <span>Bilhetes</span>
                    </div>
                    <a href="bilhetes.php" class="button button-primary">
                        <i class="fa-solid fa-ticket"></i> Comprar bilhetes
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="PerfilTabsBarra">
        <div class="PaginaContainer">
            <div class="PerfilTabs" role="tablist" aria-label="Secções do perfil">
                <button type="button" class="PerfilTabBtn ativo" role="tab" aria-selected="true" data-tab="favoritos">
                    <i class="fa-solid fa-heart"></i>
                    Animais Favoritos
                    <span class="TabContador" id="ContadorFavoritos">4</span>
                </button>
                <button type="button" class="PerfilTabBtn" role="tab" aria-selected="false" data-tab="bilhetes">
                    <i class="fa-solid fa-ticket"></i>
                    Meus Bilhetes
                    <span class="TabContador">2</span>
                </button>
            </div>
        </div>
    </div>

    <section class="SecaoPagina">
        <div class="PaginaContainer">
            <!-- Painel: Animais Favoritos -->
            <div class="PerfilPainel ativo" id="painel-favoritos" role="tabpanel">
                <div class="PainelTopo">
                    <div>
                        <h2>Os teus animais favoritos</h2>
                        <p>Guarda os teus animais preferidos para os encontrares facilmente na próxima visita.</p>
                    </div>
                    <a href="animais.php" class="simple-link">Explorar mais animais</a>
                </div>

                <div class="FavoritosGrid" id="FavoritosGrid">
                    <div class="FavoritoCard" data-animal="panda-gigante">
                        <div class="FavoritoFoto">
                            <img src="https://images.unsplash.com/photo-1564349683136-77e08dba1ef7?auto=format&fit=crop&w=1000&q=85" alt="Panda gigante">
                            <span class="EtiquetaClasse">Mamífero</span>
                            <button type="button" class="BtnRemoverFav" title="Remover dos favoritos" aria-label="Remover Panda gigante dos favoritos">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>
                        <div class="FavoritoCorpo">
                            <h3>Panda gigante</h3>
                            <span class="NomeCientifico">Ailuropoda melanoleuca</span>
                            <p class="DescricaoFav">Conhecido pela sua pelagem preta e branca, passa grande parte do dia a alimentar-se de bambu.</p>
                            <div class="FavoritoRodape">
                                <a href="especies.php?especie=mamiferos" class="LinkVerEspecie">
                                    Ver espécie <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <button type="button" class="LinkRemoverTexto">Remover</button>
                            </div>
                        </div>
                    </div>

                    <div class="FavoritoCard" data-animal="leao">
                        <div class="FavoritoFoto">
                            <img src="https://images.unsplash.com/photo-1557050543-4d5f4e07ef46?auto=format&fit=crop&w=1000&q=85" alt="Leão">
                            <span class="EtiquetaClasse">Mamífero</span>
                            <button type="button" class="BtnRemoverFav" title="Remover dos favoritos" aria-label="Remover Leão dos favoritos">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>
                        <div class="FavoritoCorpo">
                            <h3>Leão</h3>
                            <span class="NomeCientifico">Panthera leo</span>
                            <p class="DescricaoFav">Um dos maiores felinos do mundo, vive em grupos sociais na zona da savana africana.</p>
                            <div class="FavoritoRodape">
                                <a href="especies.php?especie=mamiferos" class="LinkVerEspecie">
                                    Ver espécie <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <button type="button" class="LinkRemoverTexto">Remover</button>
                            </div>
                        </div>
                    </div>

                    <div class="FavoritoCard" data-animal="arara-vermelha">
                        <div class="FavoritoFoto">
                            <img src="https://images.unsplash.com/photo-1557409518-691f9c6b1dc0?auto=format&fit=crop&w=1000&q=85" alt="Arara-vermelha">
                            <span class="EtiquetaClasse">Ave</span>
                            <button type="button" class="BtnRemoverFav" title="Remover dos favoritos" aria-label="Remover Arara-vermelha dos favoritos">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>
                        <div class="FavoritoCorpo">
                            <h3>Arara-vermelha</h3>
                            <span class="NomeCientifico">Ara macao</span>
                            <p class="DescricaoFav">Ave de plumagem vibrante e grande inteligência, muito popular no aviário tropical.</p>
                            <div class="FavoritoRodape">
                                <a href="especies.php?especie=aves" class="LinkVerEspecie">
                                    Ver espécie <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <button type="button" class="LinkRemoverTexto">Remover</button>
                            </div>
                        </div>
                    </div>

                    <div class="FavoritoCard" data-animal="axolote">
                        <div class="FavoritoFoto">
                            <img src="./assets/images/animais/axolote.jpg" alt="Axolote">
                            <span class="EtiquetaClasse">Anfíbio</span>
                            <button type="button" class="BtnRemoverFav" title="Remover dos favoritos" aria-label="Remover Axolote dos favoritos">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>
                        <div class="FavoritoCorpo">
                            <h3>Axolote</h3>
                            <span class="NomeCientifico">Ambystoma mexicanum</span>
                            <p class="DescricaoFav">Anfíbio fascinante conhecido pela sua extraordinária capacidade de regeneração.</p>
                            <div class="FavoritoRodape">
                                <a href="especies.php?especie=anfibios" class="LinkVerEspecie">
                                    Ver espécie <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <button type="button" class="LinkRemoverTexto">Remover</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="EstadoVazio" id="FavoritosVazio">
                    <i class="fa-regular fa-heart"></i>
                    <h3>Ainda não tens animais favoritos</h3>
                    <p>Explora as espécies do ZooPicoas e adiciona os teus animais preferidos à tua lista.</p>
                    <a href="animais.php" class="button button-primary">Explorar animais</a>
                </div>
            </div>

            <!-- Painel: Meus Bilhetes -->
            <div class="PerfilPainel" id="painel-bilhetes" role="tabpanel">
                <div class="PainelTopo">
                    <div>
                        <h2>Os teus bilhetes</h2>
                        <p>Consulta os teus bilhetes ativos e o histórico de visitas ao ZooPicoas.</p>
                    </div>

                    <div class="FiltrosBilhetes" role="group" aria-label="Filtrar bilhetes">
                        <button type="button" class="FiltroBtn ativo" data-filtro="todos">Todos (2)</button>
                        <button type="button" class="FiltroBtn" data-filtro="ativo">Ativos (1)</button>
                        <button type="button" class="FiltroBtn" data-filtro="utilizado">Utilizados (1)</button>
                    </div>
                </div>

                <div class="BilhetesLista" id="BilhetesLista">
                    <div class="BilheteCard" data-estado="ativo">
                        <div class="BilheteQrMini" aria-hidden="true">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>

                        <div>
                            <div class="BilheteTopo">
                                <h3>Entrada Diária — ZooPicoas</h3>
                                <span class="BadgeEstado ativo">
                                    <i class="fa-solid fa-circle-check"></i> Válido
                                </span>
                            </div>
                            <div class="BilheteMeta">
                                <span><i class="fa-regular fa-calendar"></i> 15 de janeiro de 2027</span>
                                <span><i class="fa-regular fa-clock"></i> 10:00 – 18:00</span>
                                <span><i class="fa-solid fa-users"></i> 2× Adulto, 1× Criança</span>
                                <span><i class="fa-solid fa-hashtag"></i> ZP-2027-0412</span>
                            </div>
                        </div>

                        <div class="BilheteAcoes">
                            <strong class="BilheteTotal">48,00 €</strong>
                            <button
                                type="button"
                                class="BtnVerBilhete"
                                data-codigo="ZP-2027-0412"
                                data-data="15 de janeiro de 2027"
                                data-tipo="2× Adulto, 1× Criança"
                                data-total="48,00 €"
                                data-estado="Válido"
                            >
                                <i class="fa-solid fa-qrcode"></i> Ver bilhete
                            </button>
                        </div>
                    </div>

                    <div class="BilheteCard utilizado" data-estado="utilizado">
                        <div class="BilheteQrMini" aria-hidden="true">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>

                        <div>
                            <div class="BilheteTopo">
                                <h3>Entrada Diária — ZooPicoas</h3>
                                <span class="BadgeEstado utilizado">
                                    <i class="fa-regular fa-clock"></i> Utilizado
                                </span>
                            </div>
                            <div class="BilheteMeta">
                                <span><i class="fa-regular fa-calendar"></i> 20 de outubro de 2026</span>
                                <span><i class="fa-regular fa-clock"></i> 10:00 – 18:00</span>
                                <span><i class="fa-solid fa-users"></i> 1× Adulto</span>
                                <span><i class="fa-solid fa-hashtag"></i> ZP-2026-0198</span>
                            </div>
                        </div>

                        <div class="BilheteAcoes">
                            <strong class="BilheteTotal">18,00 €</strong>
                            <button
                                type="button"
                                class="BtnVerBilhete"
                                data-codigo="ZP-2026-0198"
                                data-data="20 de outubro de 2026"
                                data-tipo="1× Adulto"
                                data-total="18,00 €"
                                data-estado="Utilizado"
                            >
                                <i class="fa-regular fa-file-lines"></i> Ver comprovativo
                            </button>
                        </div>
                    </div>
                </div>

                <div class="CtaComprarBilhetes">
                    <div>
                        <h3>Queres planear a próxima visita?</h3>
                        <p>Compra bilhetes online e evita filas à entrada do parque.</p>
                    </div>
                    <a href="bilhetes.php" class="button button-dark">
                        Comprar novos bilhetes <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal de detalhe do bilhete -->
<div class="ModalBilhete" id="ModalBilhete" role="dialog" aria-modal="true" aria-labelledby="ModalBilheteTitulo">
    <div class="ModalBilheteConteudo">
        <div class="ModalBilheteTopo">
            <h3 id="ModalBilheteTitulo">Comprovativo de Bilhete</h3>
            <button type="button" class="ModalFechar" id="ModalFechar" aria-label="Fechar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="ModalBilheteCorpo">
            <div class="ModalQrCaixa" aria-hidden="true">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <span class="ModalCodigo" id="ModalCodigo">ZP-2027-0412</span>
            <div class="ModalDetalhes">
                <div><span>Estado</span><strong id="ModalEstado">Válido</strong></div>
                <div><span>Data da visita</span><strong id="ModalData">15 de janeiro de 2027</strong></div>
                <div><span>Bilhetes</span><strong id="ModalTipo">2× Adulto, 1× Criança</strong></div>
                <div><span>Total pago</span><strong id="ModalTotal">48,00 €</strong></div>
            </div>
        </div>
    </div>
</div>

<script>
// Alternar entre separadores (Favoritos / Bilhetes)
const tabButtons = document.querySelectorAll('.PerfilTabBtn');
const paineis = document.querySelectorAll('.PerfilPainel');

tabButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const alvo = btn.dataset.tab;

        tabButtons.forEach((b) => {
            b.classList.remove('ativo');
            b.setAttribute('aria-selected', 'false');
        });
        paineis.forEach((p) => p.classList.remove('ativo'));

        btn.classList.add('ativo');
        btn.setAttribute('aria-selected', 'true');
        document.getElementById('painel-' + alvo).classList.add('ativo');
    });
});

// Remover animais favoritos (apenas frontend)
const favoritosGrid = document.getElementById('FavoritosGrid');
const favoritosVazio = document.getElementById('FavoritosVazio');
const contadorFavoritos = document.getElementById('ContadorFavoritos');
const statFavoritos = document.getElementById('StatFavoritos');

function atualizarContagemFavoritos() {
    const total = favoritosGrid.querySelectorAll('.FavoritoCard').length;
    contadorFavoritos.textContent = total;
    statFavoritos.textContent = total;
    favoritosVazio.classList.toggle('Visivel', total === 0);
}

favoritosGrid.addEventListener('click', (evento) => {
    const botaoRemover = evento.target.closest('.BtnRemoverFav, .LinkRemoverTexto');
    if (!botaoRemover) return;

    const card = botaoRemover.closest('.FavoritoCard');
    if (card) {
        card.remove();
        atualizarContagemFavoritos();
    }
});

// Filtrar bilhetes por estado
const filtroBtns = document.querySelectorAll('.FiltroBtn');
const bilheteCards = document.querySelectorAll('.BilheteCard');

filtroBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
        const filtro = btn.dataset.filtro;
        filtroBtns.forEach((b) => b.classList.remove('ativo'));
        btn.classList.add('ativo');

        bilheteCards.forEach((card) => {
            const mostrar = filtro === 'todos' || card.dataset.estado === filtro;
            card.classList.toggle('oculto', !mostrar);
        });
    });
});

// Modal de bilhete
const modalBilhete = document.getElementById('ModalBilhete');
const modalFechar = document.getElementById('ModalFechar');

document.querySelectorAll('.BtnVerBilhete').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById('ModalCodigo').textContent = btn.dataset.codigo;
        document.getElementById('ModalEstado').textContent = btn.dataset.estado;
        document.getElementById('ModalData').textContent = btn.dataset.data;
        document.getElementById('ModalTipo').textContent = btn.dataset.tipo;
        document.getElementById('ModalTotal').textContent = btn.dataset.total;
        modalBilhete.classList.add('aberto');
    });
});

function fecharModal() {
    modalBilhete.classList.remove('aberto');
}

modalFechar.addEventListener('click', fecharModal);
modalBilhete.addEventListener('click', (evento) => {
    if (evento.target === modalBilhete) fecharModal();
});
document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape') fecharModal();
});
</script>

<?php
require_once "includes/end.php";
?>
