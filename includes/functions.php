<?php 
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

function query(string $sql, array $params = []): PDOStatement
{
    global $pdo; 

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function lastInsertId(): string
{
    global $pdo;
    return $pdo->lastInsertId();
}

function exists(string $table, string $where, array $params = []): bool
{

    $sql = "SELECT 1 FROM `$table` WHERE $where LIMIT 1";
    $stmt = query($sql, $params);
    return (bool) $stmt->fetchColumn();
}


?>