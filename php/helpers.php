<?php

require_once __DIR__ . '/config.php';

function criarMailer() {
    require_once __DIR__ . '/vendor/autoload.php';
    
    global $MAIL_HOST, $MAIL_USERNAME, $MAIL_PASSWORD, $MAIL_PORT, $MAIL_ENCRYPT, $MAIL_FROM;
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host       = $MAIL_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = $MAIL_USERNAME;
    $mail->Password   = $MAIL_PASSWORD;
    $mail->CharSet    = 'UTF-8';
    
    if ($MAIL_ENCRYPT === 'tls') {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $MAIL_PORT ?: 587;
    } else {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $MAIL_PORT ?: 465;
    }
    
    $mail->setFrom($MAIL_FROM, 'Biblioteca SENAI');
    
    return $mail;
}

function setCorsHeaders() {
    global $APP_URL;
    
    header("Access-Control-Allow-Origin: {$APP_URL}");
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header('Content-Type: application/json; charset=UTF-8');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

function responderJson($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function logError($message) {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/app_error.log';
    file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n", FILE_APPEND | LOCK_EX);
}

function getJsonInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}

function autenticarRequisicao() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['tipo_usuario'])) {
        responderJson(['erro' => 'Nao autorizado. Faca login.'], 401);
    }
}

function autenticarBibliotecario() {
    autenticarRequisicao();
    
    if ($_SESSION['tipo_usuario'] !== 'bibliotecario') {
        responderJson(['erro' => 'Acesso restrito a bibliotecarios.'], 403);
    }
}
