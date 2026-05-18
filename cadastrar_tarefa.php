<?php
require_once 'db.php';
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
    <title>TaskSync - Cadastrar Tarefa</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header class="app-header">
        <div class="brand">
            <h1>TaskSync</h1>
            <p>Cadastro de Tarefa</p>
        </div>
        <nav class="top-nav">
            <a href="index.php">Início</a>
            <a href="cadastrar_usuario.php">Cadastrar Usuário</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main class="page-container form-page">
        <section class="form-card">
            <h2>Nova Tarefa</h2>
            <?php if (empty($usuarios)): ?>
                <p class="alert">Cadastre um usuário antes de registrar uma tarefa.</p>
            <?php else: ?>
                <form action="salvar_tarefa.php" method="post">
                    <label for="usuario_id">Usuário responsável</label>
                    <select id="usuario_id" name="usuario_id" required>
                        <option value="">Selecione um usuário</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?php echo $usuario['id']; ?>">
                                <?php echo htmlspecialchars($usuario['nome'] . ' - ' . $usuario['setor']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4" required></textarea>

                    <label for="setor">Setor</label>
                    <input type="text" id="setor" name="setor" required />

                    <label for="prioridade">Prioridade</label>
                    <select id="prioridade" name="prioridade" required>
                        <option value="">Selecione</option>
                        <option value="baixa">Baixa</option>
                        <option value="média">Média</option>
                        <option value="alta">Alta</option>
                    </select>

                    <button type="submit">Cadastrar Tarefa</button>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">TaskSync &copy; 2026</footer>
</body>
</html>
