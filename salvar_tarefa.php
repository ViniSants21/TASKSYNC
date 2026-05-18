<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastrar_tarefa.php');
    exit;
}

$usuario_id = intval($_POST['usuario_id'] ?? 0);
$descricao = trim($_POST['descricao'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$prioridade = trim($_POST['prioridade'] ?? '');

if ($usuario_id <= 0 || $descricao === '' || $setor === '' || $prioridade === '') {
    die('Todos os campos são obrigatórios.');
}

$validas = ['baixa','média','alta'];
if (!in_array($prioridade, $validas, true)) {
    die('Prioridade inválida.');
}

$stmt = $mysqli->prepare('INSERT INTO tarefas (usuario_id, descricao, setor, prioridade) VALUES (?, ?, ?, ?)');
$stmt->bind_param('isss', $usuario_id, $descricao, $setor, $prioridade);
if (!$stmt->execute()) {
    die('Erro ao salvar tarefa: ' . $stmt->error);
}
$stmt->close();
header('Location: cadastrar_tarefa.php?success=1');
exit;
