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

$camposObrigatorios = ['email', 'nomeUsuario', 'tituloLivro', 'autorLivro', 'dataEmprestimo', 'dataDevolucao', 'diasEmprestimo'];
foreach ($camposObrigatorios as $campo) {
    if (empty($dados[$campo])) {
        responderJson(['sucesso' => false, 'mensagem' => "Campo obrigatorio ausente: {$campo}"], 400);
    }
}

try {
    $mail = criarMailer();
    $mail->addAddress($dados['email'], $dados['nomeUsuario']);
    $mail->isHTML(true);
    $mail->Subject = "Confirmacao de Emprestimo - {$dados['tituloLivro']}";
    
    $mail->Body = "
    <html>
    <head><meta charset='UTF-8'><title>Emprestimo Confirmado</title></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #0066cc; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h2>Biblioteca SENAI</h2>
                <p>Emprestimo Confirmado</p>
            </div>
            <div style='padding: 20px; background-color: #f9f9f9; border-radius: 0 0 8px 8px;'>
                <p>Ola, <strong>" . htmlspecialchars($dados['nomeUsuario']) . "</strong>!</p>
                <p>Seu emprestimo foi confirmado com sucesso na Biblioteca SENAI.</p>
                <div style='background-color: #e9e9e9; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                    <h3 style='margin-top: 0; color: #0066cc;'>Detalhes do Livro</h3>
                    <p><strong>Titulo:</strong> " . htmlspecialchars($dados['tituloLivro']) . "</p>
                    <p><strong>Autor:</strong> " . htmlspecialchars($dados['autorLivro']) . "</p>
                </div>
                <p><strong>Informacoes do Emprestimo:</strong></p>
                <ul>
                    <li><strong>Data de Emprestimo:</strong> {$dados['dataEmprestimo']}</li>
                    <li><strong>Data de Devolucao:</strong> {$dados['dataDevolucao']}</li>
                    <li><strong>Periodo:</strong> {$dados['diasEmprestimo']} dias</li>
                </ul>
                <p><strong>Importante:</strong></p>
                <ul>
                    <li>Lembre-se de devolver o livro na data indicada</li>
                    <li>Renovacoes podem ser feitas atraves do sistema</li>
                    <li>Em caso de duvidas, entre em contato conosco</li>
                </ul>
            </div>
        </div>
    </body>
    </html>";
    
    $mail->AltBody = "Ola {$dados['nomeUsuario']}!\n\nSeu emprestimo foi confirmado na Biblioteca SENAI.\n\nLivro: {$dados['tituloLivro']} - {$dados['autorLivro']}\nData de Devolucao: {$dados['dataDevolucao']}\nPeriodo: {$dados['diasEmprestimo']} dias";
    
    $mail->send();
    responderJson(['sucesso' => true, 'mensagem' => 'Email enviado com sucesso']);
    
} catch (Exception $e) {
    logError("Erro envio email emprestimo: " . $e->getMessage());
    responderJson(['sucesso' => false, 'mensagem' => 'Erro ao enviar email'], 500);
}
