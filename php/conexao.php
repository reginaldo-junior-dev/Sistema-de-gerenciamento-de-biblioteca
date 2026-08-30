<?php

require_once __DIR__ . '/config.php';

$conexao = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conexao) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erro' => 'Erro na conexao com o banco de dados']);
    exit;
}

mysqli_set_charset($conexao, 'utf8mb4');
