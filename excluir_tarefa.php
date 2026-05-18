<?php
require_once 'db.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: gerenciar_tarefas.php');
    exit;
}
$stmt = $mysqli->prepare('DELETE FROM tarefas WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
header('Location: gerenciar_tarefas.php');
exit;
