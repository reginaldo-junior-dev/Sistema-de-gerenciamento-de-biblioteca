<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../conexao.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(['erro' => 'Metodo nao permitido'], 405);
}

$dados = getJsonInput();
$cpf = '';

if ($dados && isset($dados['cpf'])) {
    $cpf = $dados['cpf'];
} else {
    $cpf = $_POST['cpf'] ?? '';
}

$cpf = preg_replace('/\D/', '', $cpf);

if (empty($cpf)) {
    responderJson(['erro' => 'CPF nao informado'], 400);
}
if (strlen($cpf) !== 11) {
    responderJson(['erro' => 'CPF deve conter 11 digitos'], 400);
}

$stmt = $conexao->prepare("SELECT id, nome, email FROM usuarios WHERE REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?");
if (!$stmt) {
    responderJson(['erro' => 'Erro interno do servidor'], 500);
}
$stmt->bind_param('s', $cpf);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    responderJson(['erro' => 'CPF nao encontrado'], 404);
}
if (empty($usuario['email'])) {
    responderJson(['erro' => 'Usuario nao possui email cadastrado'], 400);
}

$stmt = $conexao->prepare("UPDATE tokens SET usado = 1 WHERE usuarios_id = ? AND usado = 0");
if ($stmt) {
    $stmt->bind_param('i', $usuario['id']);
    $stmt->execute();
}

$token = bin2hex(random_bytes(32));
$expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));

$stmt = $conexao->prepare("INSERT INTO tokens (usuarios_id, token, expira, usado) VALUES (?, ?, ?, 0)");
if (!$stmt) {
    responderJson(['erro' => 'Erro interno do servidor'], 500);
}
$stmt->bind_param('iss', $usuario['id'], $token, $expira_em);
$stmt->execute();

$link = "{$APP_URL}/alterarsenha?token=" . $token;

try {
    $mail = criarMailer();
    $mail->addAddress($usuario['email'], $usuario['nome']);
    $mail->isHTML(true);
    $mail->Subject = 'Redefinicao de Senha - Biblioteca SENAI';
    
    $mail->Body = "
    <html>
    <head><meta charset='UTF-8'><title>Redefinicao de Senha</title></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #0066cc; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h2>Biblioteca SENAI</h2>
                <p>Redefinicao de Senha</p>
            </div>
            <div style='padding: 20px; background-color: #f9f9f9; border-radius: 0 0 8px 8px;'>
                <p>Ola, <strong>" . htmlspecialchars($usuario['nome']) . "</strong>!</p>
                <p>Voce solicitou a redefinicao de sua senha na Biblioteca SENAI.</p>
                <p>Para criar uma nova senha, clique no botao abaixo:</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='{$link}' style='display: inline-block; background-color: #0066cc; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Redefinir Minha Senha</a>
                </p>
                <p>Ou copie e cole o link abaixo em seu navegador:</p>
                <p style='background-color: #e9e9e9; padding: 10px; word-break: break-all; font-size: 12px;'>{$link}</p>
                <p><strong>Importante:</strong></p>
                <ul>
                    <li>Este link expira em 1 hora</li>
                    <li>Se voce nao solicitou esta redefinicao, ignore este email</li>
                    <li>Nao compartilhe este link com ninguem</li>
                </ul>
            </div>
        </div>
    </body>
    </html>";
    
    $mail->AltBody = "Ola {$usuario['nome']}!\n\nVoce solicitou a redefinicao de sua senha.\n\nAcesse: {$link}\n\nEste link expira em 1 hora.\n\nSe voce nao solicitou, ignore este email.";
    
    $mail->send();
    
    $emailMascarado = substr($usuario['email'], 0, 3) . '***@' . substr(strrchr($usuario['email'], '@'), 1);
    
    responderJson([
        'sucesso' => 'Email de redefinicao enviado com sucesso!',
        'email' => $emailMascarado
    ]);
    
} catch (Exception $e) {
    logError("Erro envio email senha: " . $e->getMessage());
    responderJson(['erro' => 'Erro ao enviar email de redefinicao'], 500);
}
