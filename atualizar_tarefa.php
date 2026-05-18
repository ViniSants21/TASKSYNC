<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gerenciar_tarefas.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$usuario_id = intval($_POST['usuario_id'] ?? 0);
$descricao = trim($_POST['descricao'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$prioridade = trim($_POST['prioridade'] ?? '');
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || $usuario_id <= 0 || $descricao === '' || $setor === '' || $prioridade === '' || $status === '') {
    die('Todos os campos são obrigatórios.');
}

$validPrioridades = ['baixa','média','alta'];
$validStatus = ['a fazer','fazendo','concluído'];
if (!in_array($prioridade, $validPrioridades, true) || !in_array($status, $validStatus, true)) {
    die('Dados inválidos.');
}

$stmt = $mysqli->prepare(
    'UPDATE tarefas SET usuario_id = ?, descricao = ?, setor = ?, prioridade = ?, status = ? WHERE id = ?'
);
$stmt->bind_param('issssi', $usuario_id, $descricao, $setor, $prioridade, $status, $id);
if (!$stmt->execute()) {
    die('Erro ao atualizar tarefa: ' . $stmt->error);
}
$stmt->close();
header('Location: gerenciar_tarefas.php');
exit;
