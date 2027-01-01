<?php
require_once __DIR__ . "/../config/database.php";

/** @var PDO $pdo */

function selectAll(PDO $pdo, string $table): array
{
    $sql = "SELECT * FROM `$table`";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectId(PDO $pdo, string $table, int $id): array
{
    $sql = "SELECT * FROM `$table` WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function query(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function exists(PDO $pdo, string $table, string $where, array $params = []): bool
{
    $sql = "SELECT 1 FROM `$table` WHERE $where LIMIT 1";
    $stmt = query($pdo, $sql, $params);
    return (bool) $stmt->fetchColumn();
}
function insert(PDO $pdo, string $sql, array $params = []): string
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $pdo->lastInsertId();
}

function put(PDO $pdo, string $sql, array $params = []): int
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function delete(PDO $pdo, string $sql, array $params = []): int
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function normalizarTextoBot(string $texto): string
{
    $texto = mb_strtolower(trim($texto), "UTF-8");
    $substituicoes = [
        "á" => "a", "à" => "a", "â" => "a", "ã" => "a",
        "é" => "e", "è" => "e", "ê" => "e",
        "í" => "i", "ì" => "i", "î" => "i",
        "ó" => "o", "ò" => "o", "ô" => "o", "õ" => "o",
        "ú" => "u", "ù" => "u", "û" => "u",
        "ç" => "c",
    ];
    return strtr($texto, $substituicoes);
}

function contemAlguma(string $texto, array $palavras): bool
{
    foreach ($palavras as $palavra) {
        if (str_contains($texto, $palavra)) {
            return true;
        }
    }
    return false;
}

function darMensagemBot(PDO $pdo, string $msgUtil): string
{
    $msg = normalizarTextoBot($msgUtil);

    // saudacoes
    $saudacoes = [
        "ola", "oie", "oi", "hey", "hi", "hello",
        "bom dia", "boa tarde", "boa noite", "boas",
        "eai", "e ai", "tudo bem", "tudo bom",
        "como estas", "como vai", "saudacoes",
    ];

    if (contemAlguma($msg, $saudacoes)) {
        return "Olá! Eu sou o Tico, assistente do Zoo de Picoas. Em que posso ajudar?";
    }

    // ajuda
    if (contemAlguma($msg, ["quem es", "o que fazes", "ajuda", "opcoes", "menu"])) {
        return "Sou o Tico, o assistente do Zoo de Picoas! Podes perguntar-me sobre bilhetes, preços, horários, localização, zonas do parque ou sobre algum animal que queiras conhecer.";
    }

    // alimentacao e apresentacoes
    if (contemAlguma($msg, ["alimentacao", "comer", "alimentar", "apresentacao", "apresentacoes", "espetaculo"])) {
        return "As alimentações e apresentações acontecem todos os dias: Leões e Tigres às 11:30, Aves Tropicais às 14:30 e Répteis e Anfíbios às 16:00.";
    }

    // bilhetes e precos
    if (contemAlguma($msg, ["bilhete", "entrada", "preco", "valor", "custa", "pagar", "desconto", "estudante", "senior", "familia", "barato", "caro", "gratis", "bebe"])) {

        if (contemAlguma($msg, ["gratis", "gratuito", "bebe", "idade"])) {
            return "Crianças até aos 2 anos têm entrada gratuita! Dos 3 aos 12 anos aplica-se o bilhete Criança (14.00€).";
        }

        if (str_contains($msg, "barato")) {
            $bilhete = query($pdo, "SELECT * FROM `tipos_bilhete` WHERE ativo = 1 ORDER BY preco ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($bilhete) {
                return "O bilhete mais barato que temos é:\n" . $bilhete["nome"] . " - " . $bilhete["preco"] . "€";
            }
        }

        if (str_contains($msg, "caro")) {
            $bilhete = query($pdo, "SELECT * FROM `tipos_bilhete` WHERE ativo = 1 ORDER BY preco DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($bilhete) {
                return "O bilhete mais caro que temos é:\n" . $bilhete["nome"] . " - " . $bilhete["preco"] . "€";
            }
        }

        if (contemAlguma($msg, ["desconto", "estudante", "senior"])) {
            return "Temos desconto para bilhetes de Estudante (18.00€) e Sénior (17.50€). Para Estudante é necessário apresentar o cartão ou comprovativo de matrícula, e para Sénior é necessário ter 65 ou mais anos.";
        }

        if (str_contains($msg, "familia")) {
            return "O Bilhete Família (68.00€) dá acesso a 2 adultos e até 2 crianças com um preço especial!";
        }

        if (contemAlguma($msg, ["comprar", "onde", "online", "reservar"])) {
            return "Podes comprar os teus bilhetes online aqui no site em Visitar > Bilhetes no menu superior, ou diretamente na bilheteira à entrada do Zoo.";
        }

        if (contemAlguma($msg, ["quanto custa", "preco", "tipos", "valores", "quais", "todos"])) {
            $bilhetes = query($pdo, "SELECT * FROM `tipos_bilhete` WHERE ativo = 1 ORDER BY preco ASC")->fetchAll(PDO::FETCH_ASSOC);
            $reply = "Temos vários tipos de bilhetes:\n";
            foreach ($bilhetes as $b) {
                $reply .= $b["nome"] . " - " . $b["preco"] . "€\n";
            }
            return trim($reply);
        }

        return "Não percebi a tua dúvida sobre os bilhetes. Tenta usar palavras-chave (ex: preços, descontos, barato, comprar) ou acede a Visitar > Bilhetes no topo do site. Obrigado!";
    }

    // horarios
    if (contemAlguma($msg, ["horario", "horas", "hora", "aberto", "abre", "fecha", "funciona"])) {
        return "O Zoo de Picoas está aberto todos os dias das 10:00 às 18:00 (última entrada e bilheteira até às 17:00).";
    }

    // localizacao
    if (contemAlguma($msg, ["onde fica", "morada", "localizacao", "como chegar", "onde", "local", "metro", "lisboa", "picoas"])) {
        return "Estamos localizados na Av. Fontes Pereira de Melo, no coração de Lisboa, junto à estação de metro de Picoas (Linha Amarela)!";
    }

    // contactos
    if (contemAlguma($msg, ["contacto", "telefone", "telemovel", "email", "falar", "ligar"])) {
        return "Podes falar connosco pelo telefone +351 210 000 000 ou por email para geral@zoopicoas.pt, todos os dias das 10:00 às 18:00.";
    }

    // servicos do parque
    if (contemAlguma($msg, ["cafetaria", "comida", "restaurante", "almoco", "casa de banho", "wc", "loja", "primeiros socorros"])) {
        return "No parque encontras bilheteira na entrada sul, cafetaria e zona de merendas, casas de banho em todas as zonas, primeiros socorros na zona central e uma loja de recordações.";
    }

    // zonas e habitats
    if (contemAlguma($msg, ["zona", "zonas", "habitat", "habitats", "mapa"])) {
        $habitats = query($pdo, "SELECT * FROM `habitats` ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        if ($habitats) {
            $reply = "O Zoo está organizado em 4 zonas:\n";
            foreach ($habitats as $h) {
                $reply .= $h["nome"] . " (" . $h["localizacao"] . ")\n";
            }
            return trim($reply);
        }
    }

    // animais em perigo
    if (contemAlguma($msg, ["perigo", "ameacado", "ameacados", "extincao", "conservacao"])) {
        $ameacados = query($pdo, "SELECT nome, estado_conservacao FROM `animais` WHERE estado_conservacao IN ('Em Perigo', 'Criticamente em Perigo', 'Vulnerável') ORDER BY nome ASC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        if ($ameacados) {
            $lista = [];
            foreach ($ameacados as $a) {
                $lista[] = $a["nome"] . " (" . $a["estado_conservacao"] . ")";
            }
            return "No ZooPicoas protegemos várias espécies em risco, como: " . implode(", ", $lista) . ". Podes ver mais na secção Conservação!";
        }
    }

    // animais por classe
    $classes = [
        "mamifero" => "mamiferos",
        "ave" => "aves",
        "passaro" => "aves",
        "reptil" => "repteis",
        "repteis" => "repteis",
        "anfibio" => "anfibios",
    ];
    foreach ($classes as $palavra => $especieSlug) {
        if (str_contains($msg, $palavra)) {
            $animaisClasse = query(
                $pdo,
                "SELECT a.nome FROM `animais` a INNER JOIN `especies` e ON a.especie_id = e.id WHERE e.nome = ? ORDER BY a.nome ASC",
                [$especieSlug]
            )->fetchAll(PDO::FETCH_COLUMN);
            if ($animaisClasse) {
                return "Nessa categoria temos: " . implode(", ", $animaisClasse) . ". Podes vê-los todos na secção 'Animais'!";
            }
        }
    }

    // animais
    $animaisDB = query(
        $pdo,
        "SELECT a.*, h.nome AS habitat_nome FROM `animais` a LEFT JOIN `habitats` h ON a.habitat_id = h.id"
    )->fetchAll(PDO::FETCH_ASSOC);

    foreach ($animaisDB as $a) {
        $nomeNorm = normalizarTextoBot($a["nome"]);
        $primeiroNome = explode("-", str_replace(" ", "-", $nomeNorm))[0];

        if (str_contains($msg, $nomeNorm) || (mb_strlen($primeiroNome) >= 4 && str_contains($msg, $primeiroNome))) {
            $zona = $a["habitat_nome"] ? " na " . $a["habitat_nome"] : "";
            return $a["nome"] . ": " . $a["descricao"] . " Podes vê-lo" . $zona . " e descobrir mais na secção dos 'Animais'!";
        }
    }

    if (contemAlguma($msg, ["quantos animais", "quantas especies", "total de animais"])) {
        $total = query($pdo, "SELECT COUNT(*) FROM `animais`")->fetchColumn();
        return "Atualmente temos " . $total . " animais em destaque no nosso site, divididos por Mamíferos, Aves, Répteis e Anfíbios e Outros!";
    }

    if (contemAlguma($msg, ["animais", "animal", "especies", "especie", "ver"])) {
        return "Temos dezenas de espécies fascinantes, desde felinos e primatas a aves exóticas e répteis! Podes explorar todas as espécies na secção 'Animais' do nosso site.";
    }

    // despedidas
    if (contemAlguma($msg, ["obrigado", "obrigada", "valeu", "adeus", "tchau"])) {
        return "De nada! Se precisares de mais alguma ajuda sobre o Zoo de Picoas, estou por aqui. Até breve!";
    }

    return "Não percebi. Tenta perguntar algo sobre o Zoo, Preços, Bilhetes, Localização ou Horários, ou expressa-te com outras palavras!";
}
 