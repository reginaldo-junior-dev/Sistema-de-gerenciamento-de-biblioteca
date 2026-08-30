<?php
header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../conexao.php';

$sql = "SELECT DISTINCT genero FROM livros ORDER BY genero ASC";

$result = $conexao->query($sql);

$categorias = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categorias[] = $row['genero'];
    }
}

echo json_encode($categorias);

$conexao->close();
?>