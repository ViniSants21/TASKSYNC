<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastrar_usuario.php');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$setor = trim($_POST['setor'] ?? '');

if ($nome === '' || $email === '' || $setor === '') {
    die('Todos os campos são obrigatórios.');
}

$stmt = $mysqli->prepare('INSERT INTO usuarios (nome, email, setor) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $nome, $email, $setor);
if (!$stmt->execute()) {
    die('Erro ao salvar usuário: ' . $stmt->error);
}
$stmt->close();
header('Location: cadastrar_usuario.php?success=1');
exit;
