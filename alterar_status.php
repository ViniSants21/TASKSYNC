<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gerenciar_tarefas.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$validStatus = ['a fazer','fazendo','concluído'];

if ($id <= 0 || !in_array($status, $validStatus, true)) {
    header('Location: gerenciar_tarefas.php');
    exit;
}

$stmt = $mysqli->prepare('UPDATE tarefas SET status = ? WHERE id = ?');
$stmt->bind_param('si', $status, $id);
$stmt->execute();
$stmt->close();
header('Location: gerenciar_tarefas.php');
exit;
