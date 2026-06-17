<?php
require_once __DIR__ . '/db.php';

function getCategories() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM Categorie ORDER BY libelle");
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    $conn->close();
    return $categories;
}

function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->d > 0) return $diff->d . "j";
    if ($diff->h > 0) return $diff->h . "h";
    if ($diff->i > 0) return $diff->i . "min";
    return "à l'instant";
}
