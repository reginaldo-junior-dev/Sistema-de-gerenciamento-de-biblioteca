<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../config.php';

header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$login = trim($_POST['login'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if (empty($login) || empty($senha)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Login e senha sao obrigatorios.']);
    exit;
}

$login_normalizado = preg_replace('/[\\.\\-]/', '', $login);

$stmt = $conexao->prepare("
    SELECT id, nome, senha, tipo_usuario, cpf, email 
    FROM usuarios 
    WHERE REPLACE(REPLACE(cpf, '.', ''), '-', '') = ? OR email = ?
");
$stmt->bind_param("ss", $login_normalizado, $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuario nao encontrado.']);
    exit;
}

$usuario = $result->fetch_assoc();

if (!password_verify($senha, $usuario['senha'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Senha incorreta.']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Login bem-sucedido',
    'nome' => $usuario['nome'],
    'tipo_usuario' => $usuario['tipo_usuario'],
    'id' => $usuario['id']
]);
