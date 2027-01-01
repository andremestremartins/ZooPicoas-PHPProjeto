<?php

require_once __DIR__ . "/../config/session.php";

$tituloPagina = $tituloPagina ?? $pageTitle ?? "ZooPicoas";
$estilosPagina = $estilosPagina ?? $pageStyles ?? [];

?>
<!DOCTYPE html> 
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
    <script src="https://kit.fontawesome.com/17afc949a2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./assets/css/style.css">
    <?php foreach ($estilosPagina as $ficheiroEstilo): ?>
        <link rel="stylesheet" href="./assets/css/<?= htmlspecialchars($ficheiroEstilo, ENT_QUOTES, "UTF-8"); ?>">
    <?php endforeach; ?>
</head>
<body>
<header id="header">
    <div class="logo-container">
        <a href="index.php">
            <img src="./assets/images/logos/logoBranco.png" alt="Zoo de Picoas">
        </a>
    </div>

    <nav class="main-nav">
        <a href="animais.php" class="nav-link">Animais</a>

        <div class="dropdown-wrapper">
            <button class="dropdown-toggle" aria-expanded="false">
                O Zoo <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="dropdown-menu">
                <section class="dropdown-intro">
                    <h3>Descobre o nosso mundo.</h3>
                    <p>Conhece melhor o nosso Zoo, a sua história e missão.</p>
                </section>

                <section class="dropdown-links">
                    <a href="sobre.php" class="dropdown-item">
                        <i class="fa-solid fa-paw"></i>
                        <span><strong>Sobre o Zoo</strong><small>Conhece o nosso espaço</small></span>
                    </a>
                    <a href="mapa.php" class="dropdown-item">
                        <i class="fa-solid fa-map"></i>
                        <span><strong>Mapa do Zoo</strong><small>Explora o parque</small></span>
                    </a>
                    <a href="contactos.php" class="dropdown-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span><strong>Contactos</strong><small>Fala connosco</small></span>
                    </a>
                </section>
            </div>
        </div>

        <div class="dropdown-wrapper">
            <button class="dropdown-toggle" aria-expanded="false">
                Visitar <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="dropdown-menu">
                <section class="dropdown-intro">
                    <h3>Uma aventura espera por ti.</h3>
                    <p>Prepara a tua visita e descobre tudo o que precisas de saber.</p>
                </section>

                <section class="dropdown-links">
                    <a href="bilhetes.php" class="dropdown-item">
                        <i class="fa-solid fa-ticket"></i>
                        <span><strong>Bilhetes</strong><small>Compra os teus bilhetes</small></span>
                    </a>
                    <a href="precos.php" class="dropdown-item">
                        <i class="fa-solid fa-tags"></i>
                        <span><strong>Preços</strong><small>Consulta os preços</small></span>
                    </a>
                    <a href="horarios.php" class="dropdown-item">
                        <i class="fa-regular fa-clock"></i>
                        <span><strong>Horários</strong><small>Planeia o teu dia</small></span>
                    </a>
                    <a href="localizacao.php" class="dropdown-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span><strong>Como chegar</strong><small>Encontra-nos facilmente</small></span>
                    </a>
                </section>
            </div>
        </div>

        <div class="dropdown-wrapper">
            <button class="dropdown-toggle" aria-expanded="false">
                Conservação <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="dropdown-menu">
                <section class="dropdown-intro">
                    <h3>Proteger a vida selvagem.</h3>
                    <p>Descobre o nosso trabalho na proteção das espécies.</p>
                </section>

                <section class="dropdown-links">
                    <a href="conservacao.php" class="dropdown-item">
                        <i class="fa-solid fa-leaf"></i>
                        <span><strong>Conservação</strong><small>O nosso compromisso</small></span>
                    </a>
                    <a href="especies-ameacadas.php" class="dropdown-item">
                        <i class="fa-solid fa-earth-europe"></i>
                        <span><strong>Espécies ameaçadas</strong><small>Conhece as espécies em risco</small></span>
                    </a>
                    <a href="protecao-animal.php" class="dropdown-item">
                        <i class="fa-solid fa-shield-heart"></i>
                        <span><strong>Proteção animal</strong><small>Bem-estar dos animais</small></span>
                    </a>
                </section>
            </div>
        </div>
    </nav>

    <div class="nav-actions">
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="profile.php?id=<?= htmlspecialchars($_SESSION["user_id"]);?>" class="account-name" style="text-decoration: 0;"><?= htmlspecialchars($_SESSION["name"]); ?></a>
            <a href="logout.php" class="profile-btn" aria-label="Terminar sessão">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        <?php else: ?>
            <a href="login.php" class="profile-btn" aria-label="A minha conta">
                <i class="fa-regular fa-user"></i>
            </a>
        <?php endif; ?>
        <button onclick="PesquiseMode(true)" class="profile-btn" aria-label="Pesquisar">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <a href="bilhetes.php" class="buy-btn">
            Comprar bilhetes <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</header>
<header class="pesquiseMode none">
        <input type="text" placeholder="Pesquise o seu Animal...">
        <div class="btns">
            <button class="btn"><i class="fa-solid fa-magnifying-glass"></i></button>
            <button onclick="PesquiseMode(false)" class="btn"><i class="fa-solid fa-xmark"></i></button>
        </div>

</header>
