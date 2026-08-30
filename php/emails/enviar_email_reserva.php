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

try {
    $mail = criarMailer();
    $mail->addAddress($dados['email'], $dados['nomeUsuario']);
    $mail->isHTML(true);
    $mail->Subject = "Confirmacao de Reserva - {$dados['tituloLivro']}";
    
    $tipoReserva = $dados['tipoReserva'] ?? 'reserva';
    $tipoNome = ($tipoReserva === 'pre_reserva') ? 'Pre-reserva' : 'Reserva';
    $codigoReserva = $dados['codigoReserva'] ?? '';
    $posicaoFila = $dados['posicaoFila'] ?? '1';
    $dataReserva = $dados['dataReserva'] ?? date('d/m/Y');
    $dataExpiracao = $dados['dataExpiracao'] ?? '';
    
    $blocoCodigo = !empty($codigoReserva) ? "
    <div style='background-color: #fff3cd; border: 2px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 5px; text-align: center;'>
        <h3 style='margin-top: 0; color: #856404;'>Codigo da Reserva</h3>
        <p style='font-size: 24px; font-weight: bold; color: #856404; font-family: monospace; letter-spacing: 3px;'>{$codigoReserva}</p>
        <p style='font-size: 12px; color: #6c757d;'>Guarde este codigo para consultas futuras</p>
    </div>" : "";
    
    $mail->Body = "
    <html>
    <head><meta charset='UTF-8'><title>{$tipoNome} Confirmada</title></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #0066cc; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h2>Biblioteca SENAI</h2>
                <p>{$tipoNome} Confirmada</p>
            </div>
            <div style='padding: 20px; background-color: #f9f9f9; border-radius: 0 0 8px 8px;'>
                <p>Ola, <strong>" . htmlspecialchars($dados['nomeUsuario']) . "</strong>!</p>
                <p>Sua {$tipoNome} foi confirmada com sucesso na Biblioteca SENAI.</p>
                <div style='background-color: #e9e9e9; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                    <h3 style='margin-top: 0; color: #0066cc;'>Detalhes do Livro</h3>
                    <p><strong>Titulo:</strong> " . htmlspecialchars($dados['tituloLivro']) . "</p>
                    <p><strong>Autor:</strong> " . htmlspecialchars($dados['autorLivro']) . "</p>
                </div>
                {$blocoCodigo}
                <p><strong>Informacoes:</strong></p>
                <ul>
                    <li><strong>Posicao na fila:</strong> {$posicaoFila}</li>
                    <li><strong>Data da reserva:</strong> {$dataReserva}</li>
                    " . ($dataExpiracao ? "<li><strong>Valida ate:</strong> {$dataExpiracao}</li>" : "") . "
                </ul>
                <p><strong>Importante:</strong></p>
                <ul>
                    <li>Voce sera notificado por email quando o livro estiver disponivel</li>
                    <li>Mantenha seus dados de contato atualizados</li>
                    <li>Em caso de duvidas, entre em contato conosco</li>
                </ul>
            </div>
        </div>
    </body>
    </html>";
    
    $mail->AltBody = "Ola {$dados['nomeUsuario']}!\n\nSua {$tipoNome} foi confirmada.\n\nLivro: {$dados['tituloLivro']} - {$dados['autorLivro']}\n" . (!empty($codigoReserva) ? "Codigo: {$codigoReserva}\n" : "") . "Posicao na fila: {$posicaoFila}";
    
    $mail->send();
    responderJson(['sucesso' => true, 'mensagem' => 'Email enviado com sucesso']);
    
} catch (Exception $e) {
    logError("Erro envio email reserva: " . $e->getMessage());
    responderJson(['sucesso' => false, 'mensagem' => 'Erro ao enviar email'], 500);
}
