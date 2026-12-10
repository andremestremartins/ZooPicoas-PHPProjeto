<?php 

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


?>