<?php
require_once "config/database.php";
$classes = [
    "mamiferos" => [
        "id" => 1,
        "nome" => "Mamíferos",
        "descricao" => "Espécies de mamíferos que vivem no ZooPicoas.",
    ],
    "aves" => [
        "id" => 2,

        "nome" => "Aves",
        "descricao" => "Espécies de aves que vivem no ZooPicoas.",
    ],
    "repteis" => [
        "id" => 3,
        "nome" => "Répteis",
        "descricao" => "Espécies de répteis que vivem no ZooPicoas.",
    ],
    "anfibios" => [
        "id" => 4,

        "nome" => "Anfíbios e Outros",
        "descricao" => "Espécies de anfíbios e outros animais que vivem no ZooPicoas.",
    ],
];

$especie = strtolower(trim($_GET["especie"]));

if (!$especie) {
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
        "SELECT * FROM animals WHERE species_id = ? ORDER BY name ASC",
        [$classeSelecionada["id"]]
    );
    $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <section class="especies-conteudo">
        <?php
        foreach ($animais as $animal) {
            echo htmlspecialchars($animal['name']) . "<br>";
        }
        ?>
    </section>
</main>

<?php
require_once "includes/end.php";
?>