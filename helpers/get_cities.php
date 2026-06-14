<?php
include("../config.php");
$bdd = $GLOBALS['bdd'] ;

$method = $_GET['method'] ?? 'normal';  


if ($method === 'same_day') {
    $query = "SELECT city FROM cities WHERE same_day = 1 AND trash = 1";
} elseif ($method === 'urgent') {
  
    $query = "SELECT city FROM cities WHERE city = 'Casablanca' AND trash = 1";
} else {
    $query = "SELECT city FROM cities WHERE trash = 1";
}

$stmt = $bdd->query($query);
$cities = $stmt->fetchAll(PDO::FETCH_COLUMN);

header('Content-Type: application/json');
echo json_encode($cities);
?>