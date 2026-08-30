<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../config.php';

header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID do usuario nao fornecido']);
        exit;
    }
    
    $stmt = mysqli_prepare($conexao, "SELECT id, nome, data_nasc, cpf, celular, cep, rua, numero, complemento, bairro, cidade, estado, email, tipo_usuario FROM usuarios WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Usuario nao encontrado']);
        exit;
    }
    
    $usuario = mysqli_fetch_assoc($result);
    echo json_encode(['success' => true, 'message' => 'Usuario encontrado', 'dados' => $usuario]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? null;
    $dataNascimento = $_POST['data_nasc'] ?? null;
    $cpf = $_POST['cpf'] ?? null;
    $celular = $_POST['celular'] ?? null;
    $cep = $_POST['cep'] ?? null;
    $endereco = $_POST['rua'] ?? null;
    $numero = $_POST['numero'] ?? null;
    $complemento = $_POST['complemento'] ?? null;
    $bairro = $_POST['bairro'] ?? null;
    $cidade = $_POST['cidade'] ?? null;
    $estado = $_POST['estado'] ?? null;
    $email = $_POST['email'] ?? null;
    $tipoUsuario = $_POST['tipo_usuario'] ?? null;
    
    if (!$id || !$nome || !$cpf || !$email || !$celular) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados obrigatorios nao fornecidos']);
        exit;
    }
    
    $stmt = mysqli_prepare(
        $conexao, 
        "UPDATE usuarios SET 
        nome = ?, data_nasc = ?, cpf = ?, celular = ?, cep = ?, 
        rua = ?, numero = ?, complemento = ?, bairro = ?, cidade = ?, 
        estado = ?, email = ?, tipo_usuario = ? 
        WHERE id = ?"
    );
    
    mysqli_stmt_bind_param(
        $stmt, 
        "sssssssssssssi", 
        $nome, 
        $dataNascimento, 
        $cpf, 
        $celular, 
        $cep, 
        $endereco, 
        $numero, 
        $complemento, 
        $bairro, 
        $cidade, 
        $estado, 
        $email,
        $tipoUsuario,
        $id
    );
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Usuario atualizado com sucesso']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar usuario.']);
    }
    
    mysqli_stmt_close($stmt);
}

mysqli_close($conexao);
