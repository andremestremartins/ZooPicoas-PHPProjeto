<?php
require_once "config/database.php";
$classes = [
    "mamiferos" => [
        "id" => 1,
        "nome" => "Mamíferos",
        "descricao" => "Espécies de mamíferos que vivem no ZooPicoas.",
        "fallback" => "mamiferos.png",
    ],
    "aves" => [
        "id" => 2,
        "nome" => "Aves",
        "descricao" => "Espécies de aves que vivem no ZooPicoas.",
        "fallback" => "aves.png",
    ],
    "repteis" => [
        "id" => 3,
        "nome" => "Répteis",
        "descricao" => "Espécies de répteis que vivem no ZooPicoas.",
        "fallback" => "repteis.png",
    ],
    "anfibios" => [
        "id" => 4,
        "nome" => "Anfíbios e Outros",
        "descricao" => "Espécies de anfíbios e outros animais que vivem no ZooPicoas.",
        "fallback" => "anfibios.jpg",
    ],
];

$especie = strtolower(trim($_GET["especie"] ?? ""));

if (!$especie || !isset($classes[$especie])) {
    header("Location: ./404.php");
    exit();
}

$classeSelecionada = $classes[$especie];

$pageTitle = $classeSelecionada
    ? $classeSelecionada["nome"] . " | ZooPicoas"
    : "Espécies | ZooPicoas";
$pageStyles = ["especies.css"];
if ($classeSelecionada) {
    $pageStyles[] = "heroEspecies" . $especie . ".css";
}

require_once "includes/header.php";
require_once "includes/functions.php"
?>

<main>
    <section class="especies-hero">
        <div class="especies-container">
            <a href="animais.php" class="especies-voltar">
                <i class="fa-solid fa-arrow-left"></i> Voltar a animais
            </a>

            <?php if ($classeSelecionada): ?>
                <h1><?= htmlspecialchars($classeSelecionada["nome"], ENT_QUOTES, "UTF-8"); ?></h1>
                <p><?= htmlspecialchars($classeSelecionada["descricao"], ENT_QUOTES, "UTF-8"); ?></p>
            <?php else: ?>
                <h1>Espécies</h1>
                <p>Escolhe uma classe para ver as espécies disponíveis.</p>
            <?php endif; ?>
        </div>
    </section>
    <?php
    $stmt = query($pdo,
        "SELECT a.*, h.nome AS habitat_nome
         FROM animais a
         LEFT JOIN habitats h ON a.habitat_id = h.id
         WHERE a.especie_id = ?
         ORDER BY a.nome ASC",
        [$classeSelecionada["id"]]
    );
    $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $fallbackImagem = $classeSelecionada["fallback"];
    ?>
    <section class="especies-conteudo">
        <div class="especies-container">
            <div class="especies-cabecalho-lista">
                <h2>Animais em destaque</h2>
                <span><?= count($animais); ?> espécies</span>
            </div>

            <?php if (empty($animais)): ?>
                <p class="animais-vazio">Ainda não existem animais registados nesta categoria.</p>
            <?php else: ?>
                <div class="animais-grid">
                    <?php foreach ($animais as $animal): ?>
                        <?php
                        $imagem = $animal["imagem"] ?: $fallbackImagem;
                        ?>
                        <article class="animal-card">
                            <div class="animal-card-media">
                                <img
                                    src="./assets/images/animais/<?= htmlspecialchars($imagem, ENT_QUOTES, "UTF-8"); ?>"
                                    alt="<?= htmlspecialchars($animal["nome"], ENT_QUOTES, "UTF-8"); ?>"
                                    onerror="this.onerror=null; this.src='./assets/images/animais/<?= htmlspecialchars($fallbackImagem, ENT_QUOTES, "UTF-8"); ?>';"
                                >
                                <?php if (!empty($animal["estado_conservacao"])): ?>
                                    <span class="animal-estado"><?= htmlspecialchars($animal["estado_conservacao"], ENT_QUOTES, "UTF-8"); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="animal-card-body">
                                <h3><?= htmlspecialchars($animal["nome"], ENT_QUOTES, "UTF-8"); ?></h3>
                                <p class="animal-descricao"><?= htmlspecialchars($animal["descricao"], ENT_QUOTES, "UTF-8"); ?></p>
                                <?php if (!empty($animal["habitat_nome"])): ?>
                                    <div class="animal-meta">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <span><?= htmlspecialchars($animal["habitat_nome"], ENT_QUOTES, "UTF-8"); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
require_once "includes/end.php";
?>