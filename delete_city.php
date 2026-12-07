<?php
// SkyCast - Remove a city from My Cities
require_once __DIR__ . '/config.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id > 0 && $pdo) {
    try {
        $stmt = $pdo->prepare('DELETE FROM saved_cities WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Demo mode: nothing to delete in MySQL.
    }
}

header('Location: index.php');
exit;
