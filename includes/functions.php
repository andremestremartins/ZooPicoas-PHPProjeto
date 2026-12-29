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

function darMensagemBot(PDO $pdo, string $msgUtil): string
{
    $saudacoes = [
        "ola", "olá", "oie", "oi", "hey", "hi", "hello",
        "bom dia", "boa tarde", "boa noite", "boas",
        "eai", "e aí", "tudo bem", "tudo bom",
        "como estas", "como estás", "como vai",
        "saudações", "saudacoes",
    ];

    foreach ($saudacoes as $s) {
        if (str_contains($msgUtil, $s)) {
            return "Olá! Eu sou o Tico, assistente do Zoo de Picoas. Em que posso ajudar?";
        }
    }

   
    if (str_contains($msgUtil, "bilhete") || str_contains($msgUtil, "entrada") || str_contains($msgUtil, "preco") || str_contains($msgUtil, "preço")) {
        
        if (str_contains($msgUtil, "gratis") || str_contains($msgUtil, "grátis") || str_contains($msgUtil, "bebe") || str_contains($msgUtil, "bebé") || str_contains($msgUtil, "idade")) {
            return "Crianças até aos 2 anos têm entrada gratuita! Dos 3 aos 12 anos aplica-se o bilhete Criança (14.00€).";
        }

        if (str_contains($msgUtil, "barato")) {
            $bilhete = query($pdo, "SELECT * FROM `tipos_bilhete` ORDER BY preco ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($bilhete) {
                return "O bilhete mais barato que temos é:\n" . $bilhete["nome"] . " - " . $bilhete["preco"] . "€";
            }
        }

        if (str_contains($msgUtil, "caro")) {
            $bilhete = query($pdo, "SELECT * FROM `tipos_bilhete` ORDER BY preco DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($bilhete) {
                return "O bilhete mais caro que temos é:\n" . $bilhete["nome"] . " - " . $bilhete["preco"] . "€";
            }
        }

        if (str_contains($msgUtil, "desconto") || str_contains($msgUtil, "estudante") || str_contains($msgUtil, "senior") || str_contains($msgUtil, "sénior")) {
            return "Temos desconto para bilhetes de Estudante e Sénior. Para Estudante é necessário apresentar o cartão ou comprovativo de matrícula, e para Sénior é necessário ter mais de 67 anos.";
        }

        if (str_contains($msgUtil, "familia") || str_contains($msgUtil, "família")) {
            return "O Bilhete Família dá acesso a 2 adultos e 2 crianças (até aos 12 anos) com um preço especial!";
        }

        if (str_contains($msgUtil, "comprar") || str_contains($msgUtil, "onde") || str_contains($msgUtil, "online")) {
            return "Podes comprar os teus bilhetes online aqui no site em Visitar > Bilhetes no menu superior, ou diretamente na bilheteira à entrada do Zoo.";
        }

        if (str_contains($msgUtil, "quanto custa") || str_contains($msgUtil, "preco") || str_contains($msgUtil, "preço") || str_contains($msgUtil, "tipos") || str_contains($msgUtil, "valores")) {
            $bilhetes = query($pdo, "SELECT * FROM `tipos_bilhete` ORDER BY preco ASC")->fetchAll(PDO::FETCH_ASSOC);
            $reply = "Temos vários tipos de bilhetes:\n";
            foreach ($bilhetes as $b) {
                $reply .= $b["nome"] . " - " . $b["preco"] . "€\n";
            }
            return $reply;
        }

        return "Não percebi a tua dúvida sobre os bilhetes. Tenta usar palavras-chave (ex: preços, descontos, barato, comprar) ou acede a Visitar > Bilhetes no topo do site. Obrigado!";
    }

   
    if (str_contains($msgUtil, "horario") || str_contains($msgUtil, "horário") || str_contains($msgUtil, "horas") || str_contains($msgUtil, "aberto") || str_contains($msgUtil, "abre") || str_contains($msgUtil, "fecha")) {
        return "O Zoo de Picoas está aberto todos os dias das 10:00 às 19:00 (última entrada às 18:00).";
    }

   
    if (str_contains($msgUtil, "onde fica") || str_contains($msgUtil, "morada") || str_contains($msgUtil, "localizacao") || str_contains($msgUtil, "localização") || str_contains($msgUtil, "como chegar") || str_contains($msgUtil, "picoas")) {
        return "Estamos localizados no coração de Lisboa, junto à estação de metro de Picoas (Linha Amarela)!";
    }

    
    if (str_contains($msgUtil, "animais") || str_contains($msgUtil, "animal") || str_contains($msgUtil, "especies") || str_contains($msgUtil, "espécies") || str_contains($msgUtil, "ver")) {
        return "Temos dezenas de espécies fascinantes, desde felinos e primatas a aves exóticas e répteis! Podes explorar todas as espécies na secção 'Animais' do nosso site.";
    }

    
    if (str_contains($msgUtil, "obrigado") || str_contains($msgUtil, "obrigada") || str_contains($msgUtil, "valeu") || str_contains($msgUtil, "adeus") || str_contains($msgUtil, "tchau")) {
        return "De nada! Se precisares de mais alguma ajuda sobre o Zoo de Picoas, estou por aqui. Até breve!";
    }

    return "Não percebi. Tenta perguntar algo sobre o Zoo, Preços, Bilhetes, Localização ou Horários, ou expressa-te com outras palavras!";
}
