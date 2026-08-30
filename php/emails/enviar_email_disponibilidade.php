<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../vendor/autoload.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(['sucesso' => false, 'mensagem' => 'Metodo nao permitido'], 405);
}

$dados = getJsonInput();

if (!$dados) {
    responderJson(['sucesso' => false, 'mensagem' => 'Dados invalidos'], 400);
}

$camposObrigatorios = ['email', 'nomeUsuario', 'tituloLivro', 'autorLivro'];
foreach ($camposObrigatorios as $campo) {
    if (empty($dados[$campo])) {
        responderJson(['sucesso' => false, 'mensagem' => "Campo obrigatorio ausente: {$campo}"], 400);
    }
}

$tipoReserva = $dados['tipoReserva'] ?? 'reserva';
$tipoNome = ($tipoReserva === 'pre_reserva') ? 'Pre-reserva' : 'Reserva';
$dataReserva = $dados['dataReserva'] ?? date('d/m/Y H:i');
$dataDisponibilidade = $dados['dataDisponibilidade'] ?? date('d/m/Y H:i');

try {
    $mail = criarMailer();
    $mail->addAddress($dados['email'], $dados['nomeUsuario']);
    $mail->addReplyTo($GLOBALS['MAIL_FROM'], 'Biblioteca SENAI');
    $mail->isHTML(true);
    $mail->Subject = "Livro Disponivel - {$tipoNome} - Biblioteca SENAI";
    
    $mail->Body = "
    <!DOCTYPE html>
    <html lang='pt-BR'>
    <head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;'>
        <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
            <h1 style='color: white; margin: 0; font-size: 28px;'>Biblioteca SENAI</h1>
            <p style='color: #f0f0f0; margin: 10px 0 0 0; font-size: 16px;'>Seu livro esta disponivel!</p>
        </div>
        <div style='background-color: #ffffff; padding: 30px; border-radius: 0 0 10px 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>
            <div style='text-align: center; margin-bottom: 30px;'>
                <h2 style='color: #667eea; margin-bottom: 10px;'>Ola, " . htmlspecialchars($dados['nomeUsuario']) . "!</h2>
                <p>Otimas noticias! O livro que voce reservou esta disponivel para emprestimo.</p>
                <div style='background-color: #e9e9e9; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                    <h3 style='margin-top: 0; color: #0066cc;'>Detalhes do Livro</h3>
                    <p><strong>Titulo:</strong> " . htmlspecialchars($dados['tituloLivro']) . "</p>
                    <p><strong>Autor:</strong> " . htmlspecialchars($dados['autorLivro']) . "</p>
                </div>
                <p><strong>Informacoes da {$tipoNome}:</strong></p>
                <ul style='text-align: left; display: inline-block;'>
                    <li><strong>Data da reserva:</strong> {$dataReserva}</li>
                    <li><strong>Disponivel desde:</strong> {$dataDisponibilidade}</li>
                    <li><strong>Status:</strong> Disponivel para emprestimo</li>
                </ul>
                <div style='background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <h4 style='margin-top: 0; color: #155724;'>Acao Necessaria</h4>
                    <p><strong>Dirija-se a biblioteca o mais rapido possivel para retirar seu livro!</strong></p>
                </div>
                <p><strong>Importante:</strong></p>
                <ul style='text-align: left; display: inline-block;'>
                    <li>Voce tem prioridade para retirar este livro</li>
                    <li>Dirija-se a biblioteca com um documento de identificacao</li>
                    <li>Sua reserva pode expirar se nao for retirada em tempo habil</li>
                </ul>
            </div>
        </div>
    </body>
    </html>";
    
    $mail->AltBody = "Ola {$dados['nomeUsuario']}!\n\nO livro que voce reservou esta disponivel.\n\nTitulo: {$dados['tituloLivro']}\nAutor: {$dados['autorLivro']}\n\nDirija-se a biblioteca para retirar seu livro!";
    
    $mail->send();
    responderJson(['sucesso' => true, 'mensagem' => 'Email enviado com sucesso']);
    
} catch (Exception $e) {
    logError("Erro envio email disponibilidade: " . $e->getMessage());
    responderJson(['sucesso' => false, 'mensagem' => 'Erro ao enviar email'], 500);
}
