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

$camposObrigatorios = ['email', 'nomeUsuario', 'tituloLivro', 'autorLivro', 'dataEmprestimo', 'dataDevolucao'];
foreach ($camposObrigatorios as $campo) {
    if (empty($dados[$campo])) {
        responderJson(['sucesso' => false, 'mensagem' => "Campo obrigatorio ausente: {$campo}"], 400);
    }
}

try {
    $mail = criarMailer();
    $mail->addAddress($dados['email'], $dados['nomeUsuario']);
    $mail->isHTML(true);
    $mail->Subject = 'Emprestimo Realizado - Biblioteca SENAI';
    
    $mail->Body = '
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f4f4f4;">
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
            <div style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
                <h1>Emprestimo Realizado</h1>
                <p>Biblioteca SENAI</p>
            </div>
            <p>Ola, <strong>' . htmlspecialchars($dados['nomeUsuario']) . '</strong>!</p>
            <p>Seu emprestimo foi realizado com sucesso pelo bibliotecario:</p>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea;">
                <h3>Informacoes do Livro</h3>
                <p><strong>Titulo:</strong> ' . htmlspecialchars($dados['tituloLivro']) . '</p>
                <p><strong>Autor:</strong> ' . htmlspecialchars($dados['autorLivro']) . '</p>
            </div>
            <div style="display: flex; justify-content: space-between; margin: 20px 0;">
                <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 5px;">
                    <h4>Data do Emprestimo</h4>
                    <p><strong>' . htmlspecialchars($dados['dataEmprestimo']) . '</strong></p>
                </div>
                <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 5px;">
                    <h4>Data de Devolucao</h4>
                    <p><strong>' . htmlspecialchars($dados['dataDevolucao']) . '</strong></p>
                </div>
            </div>
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <h4>Importante</h4>
                <ul>
                    <li>Devolva o livro ate a data prevista</li>
                    <li>Mantenha o livro em bom estado</li>
                </ul>
            </div>
            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #666;">
                <p>Atenciosamente,<br><strong>Equipe da Biblioteca SENAI</strong></p>
                <p><small>Este e um email automatico, nao responda.</small></p>
            </div>
        </div>
    </body>
    </html>';
    
    $mail->AltBody = "Ola {$dados['nomeUsuario']}!\n\nSeu emprestimo foi realizado pelo bibliotecario.\n\nLivro: {$dados['tituloLivro']}\nAutor: {$dados['autorLivro']}\nData do Emprestimo: {$dados['dataEmprestimo']}\nData de Devolucao: {$dados['dataDevolucao']}\n\nAtenciosamente, Biblioteca SENAI";
    
    $mail->send();
    responderJson(['sucesso' => true, 'mensagem' => 'Email enviado com sucesso']);
    
} catch (Exception $e) {
    logError("Erro envio email bibliotecario: " . $e->getMessage());
    responderJson(['sucesso' => false, 'mensagem' => 'Erro ao enviar email'], 500);
}
