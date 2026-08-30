<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../config.php';

header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$query = "SELECT id, nome, email, cpf, celular, data_nasc, cep, rua, numero, complemento, bairro, cidade, estado FROM usuarios ORDER BY nome ASC";
$result = mysqli_query($conexao, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar usuarios.']);
    exit;
}

$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row;
}

echo json_encode(['success' => true, 'message' => 'Usuarios encontrados', 'dados' => $usuarios]);
