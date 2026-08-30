<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../config.php';

header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$id = $_POST['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID do usuario nao fornecido']);
    exit;
}

$stmt = mysqli_prepare($conexao, "DELETE FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Usuario excluido com sucesso']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir usuario.']);
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
