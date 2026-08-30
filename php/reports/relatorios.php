<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../config.php';

header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['tipo_usuario'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuario nao autenticado.']);
    exit;
}

if ($_SESSION['tipo_usuario'] !== 'bibliotecario') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit;
}

try {
    $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM livros");
    $stmt->execute();
    $result = $stmt->get_result();
    $livrosCadastrados = $result->fetch_assoc()['total'];

    $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM emprestimos");
    $stmt->execute();
    $result = $stmt->get_result();
    $totalEmprestimos = $result->fetch_assoc()['total'];

    $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM emprestimos WHERE status = 'ativo'");
    $stmt->execute();
    $result = $stmt->get_result();
    $livrosAtualmenteEmprestados = $result->fetch_assoc()['total'];

    $stmt = $conexao->prepare("
        SELECT l.titulo, COUNT(e.id) as total_emprestimos 
        FROM livros l 
        LEFT JOIN copias c ON l.id = c.livro_id
        LEFT JOIN emprestimos e ON c.id = e.copia_id 
        GROUP BY l.id, l.titulo 
        ORDER BY total_emprestimos DESC 
        LIMIT 1
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $livroMaisEmprestado = $result->fetch_assoc();
    
    if (!$livroMaisEmprestado || $livroMaisEmprestado['total_emprestimos'] == 0) {
        $livroMaisEmprestado = [
            'titulo' => 'Nenhum emprestimo registrado',
            'total_emprestimos' => 0
        ];
    }
    
    $dadosRelatorios = [
        'livrosCadastrados' => (int)$livrosCadastrados,
        'livrosEmprestados' => (int)$totalEmprestimos,
        'livrosAtualmenteEmprestados' => (int)$livrosAtualmenteEmprestados,
        'livroMaisEmprestado' => [
            'titulo' => $livroMaisEmprestado['titulo'],
            'total_emprestimos' => (int)$livroMaisEmprestado['total_emprestimos']
        ]
    ];

    echo json_encode(['success' => true, 'message' => 'Dados carregados', 'dados' => $dadosRelatorios]);

} catch (Exception $e) {
    logError("Erro relatorios: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro interno do servidor.']);
}
