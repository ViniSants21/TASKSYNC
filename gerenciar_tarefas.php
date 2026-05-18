<?php
require_once 'db.php';
$statusKeys = ['a fazer' => 'A Fazer', 'fazendo' => 'Fazendo', 'concluído' => 'Concluído'];
$tarefasPorStatus = [];
$result = $mysqli->query(
    'SELECT t.id, t.descricao, t.setor, t.prioridade, t.data_cadastro, t.status, u.nome AS usuario_nome
     FROM tarefas t
     JOIN usuarios u ON u.id = t.usuario_id
     ORDER BY t.data_cadastro DESC'
);
while ($row = $result->fetch_assoc()) {
    $tarefasPorStatus[$row['status']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TaskSync - Gerenciar Tarefas</title>
    <link rel="stylesheet" href="styles.css" />
    <script src="scripts.js" defer></script>
</head>
<body>
    <header class="app-header">
        <div class="brand">
            <h1>TaskSync</h1>
            <p>Quadro de Gerenciamento</p>
        </div>
        <nav class="top-nav">
            <a href="index.php">Início</a>
            <a href="cadastrar_usuario.php">Cadastrar Usuário</a>
            <a href="cadastrar_tarefa.php">Cadastrar Tarefa</a>
        </nav>
    </header>

    <main class="page-container board-page">
        <section class="board">
            <?php foreach ($statusKeys as $statusKey => $statusLabel): ?>
                <div class="board-column">
                    <h2><?php echo $statusLabel; ?></h2>
                    <?php if (!empty($tarefasPorStatus[$statusKey])): ?>
                        <?php foreach ($tarefasPorStatus[$statusKey] as $tarefa): ?>
                            <article class="task-card">
                                <div class="task-meta">
                                    <span class="badge"><?php echo htmlspecialchars($tarefa['prioridade']); ?></span>
                                    <span class="task-date"><?php echo htmlspecialchars($tarefa['data_cadastro']); ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($tarefa['descricao']); ?></h3>
                                <p><strong>Responsável:</strong> <?php echo htmlspecialchars($tarefa['usuario_nome']); ?></p>
                                <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                                <div class="card-actions">
                                    <a class="button small" href="editar_tarefa.php?id=<?php echo $tarefa['id']; ?>">Editar</a>
                                    <a class="button small danger" href="excluir_tarefa.php?id=<?php echo $tarefa['id']; ?>" onclick="return confirmarExclusao();">Excluir</a>
                                </div>
                                <form class="status-form" action="alterar_status.php" method="post">
                                    <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>" />
                                    <label for="status-<?php echo $tarefa['id']; ?>">Mover para:</label>
                                    <select id="status-<?php echo $tarefa['id']; ?>" name="status" onchange="this.form.submit()">
                                        <?php foreach ($statusKeys as $optionKey => $optionLabel): ?>
                                            <option value="<?php echo $optionKey; ?>" <?php echo $optionKey === $tarefa['status'] ? 'selected' : ''; ?>>
                                                <?php echo $optionLabel; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-column">Nenhuma tarefa nesta coluna.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="footer">TaskSync &copy; 2026</footer>
</body>
</html>
