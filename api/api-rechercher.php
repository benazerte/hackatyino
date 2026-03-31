<?php
declare(strict_types=1);

include_once __DIR__ . '/../util/bdd.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

try {
    $pdo = connexionBdd();

    $critere = filter_input(INPUT_GET, 'recherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';

    $sql = "SELECT DATE_FORMAT(dateHeureDebut, '%d/%m/%Y') AS dateDebut, ville, theme
            FROM HACKATHON
            WHERE ville LIKE :ville OR theme LIKE :theme
            ORDER BY dateHeureDebut, ville";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':ville', '%' . $critere . '%', PDO::PARAM_STR);
    $stmt->bindValue(':theme', '%' . $critere . '%', PDO::PARAM_STR);
    $stmt->execute();

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['erreur' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}