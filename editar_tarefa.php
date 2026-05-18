<?php
require_once 'db.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: gerenciar_tarefas.php');
    exit;
}
$stmt = $mysqli->prepare('SELECT id, usuario_id, descricao, setor, prioridade, status FROM tarefas WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$tarefa = $result->fetch_assoc();
$stmt->close();
if (!$tarefa) {
    header('Location: gerenciar_tarefas.php');
    exit;
}
$usuarios = [];
$result = $mysqli->query('SELECT id, nome, setor FROM usuarios ORDER BY nome');
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TaskSync - Editar Tarefa</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header class="app-header">
        <div class="brand">
            <h1>TaskSync</h1>
            <p>Editar Tarefa</p>
        </div>
        <nav class="top-nav">
            <a href="index.php">Início</a>
            <a href="cadastrar_usuario.php">Cadastrar Usuário</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main class="page-container form-page">
        <section class="form-card">
            <h2>Editar Tarefa</h2>
            <form action="atualizar_tarefa.php" method="post">
                <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>" />

                <label for="usuario_id">Usuário responsável</label>
                <select id="usuario_id" name="usuario_id" required>
                    <?php foreach ($usuarios as $usuario): ?>
                        <option value="<?php echo $usuario['id']; ?>" <?php echo $usuario['id'] == $tarefa['usuario_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($usuario['nome'] . ' - ' . $usuario['setor']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="4" required><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>

                <label for="setor">Setor</label>
                <input type="text" id="setor" name="setor" value="<?php echo htmlspecialchars($tarefa['setor']); ?>" required />

                <label for="prioridade">Prioridade</label>
                <select id="prioridade" name="prioridade" required>
                    <option value="baixa" <?php echo $tarefa['prioridade'] === 'baixa' ? 'selected' : ''; ?>>Baixa</option>
                    <option value="média" <?php echo $tarefa['prioridade'] === 'média' ? 'selected' : ''; ?>>Média</option>
                    <option value="alta" <?php echo $tarefa['prioridade'] === 'alta' ? 'selected' : ''; ?>>Alta</option>
                </select>

                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="a fazer" <?php echo $tarefa['status'] === 'a fazer' ? 'selected' : ''; ?>>A Fazer</option>
                    <option value="fazendo" <?php echo $tarefa['status'] === 'fazendo' ? 'selected' : ''; ?>>Fazendo</option>
                    <option value="concluído" <?php echo $tarefa['status'] === 'concluído' ? 'selected' : ''; ?>>Concluído</option>
                </select>

                <button type="submit">Atualizar Tarefa</button>
            </form>
        </section>
    </main>

    <footer class="footer">TaskSync &copy; 2026</footer>
</body>
</html>
