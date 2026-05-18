<?php
require_once 'db.php';
$totalUsuarios = $mysqli->query('SELECT COUNT(*) AS total FROM usuarios')->fetch_assoc()['total'];
$totalTarefas = $mysqli->query('SELECT COUNT(*) AS total FROM tarefas')->fetch_assoc()['total'];
$statusCounts = [];
$result = $mysqli->query("SELECT status, COUNT(*) AS total FROM tarefas GROUP BY status");
while ($row = $result->fetch_assoc()) {
    $statusCounts[$row['status']] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TaskSync - Início</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header class="app-header">
        <div class="brand">
            <h1>TaskSync</h1>
            <p>Sistema de gerenciamento de tarefas</p>
        </div>
        <nav class="top-nav">
            <a href="cadastrar_usuario.php">Cadastrar Usuário</a>
            <a href="cadastrar_tarefa.php">Cadastrar Tarefa</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main class="page-container">
        <section class="hero-card">
            <h2>Bem-vindo ao TaskSync</h2>
            <p>Organize tarefas por usuário, setor e prioridade usando um quadro visual inspirado em Kanban.</p>
        </section>

        <section class="summaries">
            <article class="summary-card">
                <h3>Usuários cadastrados</h3>
                <span><?php echo $totalUsuarios; ?></span>
            </article>
            <article class="summary-card">
                <h3>Tarefas cadastradas</h3>
                <span><?php echo $totalTarefas; ?></span>
            </article>
            <article class="summary-card">
                <h3>Status</h3>
                <div class="status-list">
                    <div>A Fazer: <?php echo $statusCounts['a fazer'] ?? 0; ?></div>
                    <div>Fazendo: <?php echo $statusCounts['fazendo'] ?? 0; ?></div>
                    <div>Concluído: <?php echo $statusCounts['concluído'] ?? 0; ?></div>
                </div>
            </article>
        </section>

        <section class="intro-text">
            <h2>Como usar</h2>
            <ul>
                <li>Cadastre primeiro um usuário.</li>
                <li>Depois, crie tarefas vinculadas a esse usuário.</li>
                <li>Gerencie as tarefas no quadro e altere o status conforme o progresso.</li>
            </ul>
        </section>
    </main>

    <footer class="footer">TaskSync &copy; 2026</footer>
</body>
</html>
