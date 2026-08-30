<?php
require_once __DIR__ . '/../conexao.php';

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: {$APP_URL}");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: *");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data) {
    $data = $_POST;
}


if (empty($data['id'])) {
    echo json_encode(["success" => false, "message" => "ID do livro não fornecido."]);
    exit;
}


$camposObrigatorios = ['titulo', 'autor', 'isbn', 'editora', 'ano', 'genero', 'paginas', 'idioma'];
foreach ($camposObrigatorios as $campo) {
    if (empty($data[$campo])) {
        echo json_encode(["success" => false, "message" => "Campo obrigatório '$campo' não preenchido."]);
        exit;
    }
}


$id = intval($data['id']);
$titulo = trim($data['titulo']);
$autor = trim($data['autor']);
$isbn = trim($data['isbn']);
$editora = trim($data['editora']);
$ano = intval($data['ano']);
$genero = trim($data['genero']);
$paginas = intval($data['paginas']);
$idioma = trim($data['idioma']);
$descricao = trim($data['descricao'] ?? '');
$cdd = trim($data['cdd'] ?? '');
$localizacao = trim($data['localizacao'] ?? '');
$quantidadeCopias = intval($data['quantidadeCopias'] ?? 1);


$stmt = $conexao->prepare("SELECT capa FROM livros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Livro não encontrado."]);
    $stmt->close();
    exit;
}

$livro = $result->fetch_assoc();
$capaAtual = $livro['capa'];
$stmt->close();


$caminhoDestino = $capaAtual;
if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
    $uploadsDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    $ext = pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION);
    $nomeArquivo = uniqid('capa_') . '.' . $ext;
    $caminhoCompleto = $uploadsDir . $nomeArquivo;
    $caminhoDestino = 'uploads/' . $nomeArquivo;
    move_uploaded_file($_FILES['capa']['tmp_name'], $caminhoCompleto);
    

    if ($capaAtual && $capaAtual !== 'img/Biblioteca.png' && file_exists(__DIR__ . '/../' . $capaAtual)) {
        @unlink(__DIR__ . '/../' . $capaAtual);
    }
}


$stmt = $conexao->prepare("UPDATE livros SET 
    titulo = ?, autor = ?, isbn = ?, editora = ?, ano = ?, 
    genero = ?, paginas = ?, idioma = ?, descricao = ?, capa = ?, cdd = ?, localizacao = ?, quantidade_copias = ? 
    WHERE id = ?");
$stmt->bind_param("ssssisssssssii",
    $titulo, $autor, $isbn, $editora, $ano, $genero, $paginas, $idioma, $descricao, $caminhoDestino, $cdd, $localizacao, $quantidadeCopias, $id);

if ($stmt->execute()) {
    $stmtCount = $conexao->prepare("SELECT COUNT(*) as total FROM copias WHERE livro_id = ?");
    $stmtCount->bind_param("i", $id);
    $stmtCount->execute();
    $resultCount = $stmtCount->get_result();
    $row = $resultCount->fetch_assoc();
    $copiasExistentes = (int)$row['total'];
    $stmtCount->close();
    
    if ($quantidadeCopias > $copiasExistentes) {
        for ($i = $copiasExistentes + 1; $i <= $quantidadeCopias; $i++) {
            $codigoCopia = $id . '-' . $i;
            $stmtCopia = $conexao->prepare("INSERT INTO copias (livro_id, codigo_copia) VALUES (?, ?)");
            $stmtCopia->bind_param("is", $id, $codigoCopia);
            $stmtCopia->execute();
            $stmtCopia->close();
        }
    }
    
    echo json_encode(["success" => true, "message" => "Livro atualizado com sucesso!"]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao atualizar livro: " . $stmt->error]);
}

$stmt->close();
$conexao->close();
?>