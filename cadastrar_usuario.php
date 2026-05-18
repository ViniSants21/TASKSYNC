<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TaskSync - Cadastrar Usuário</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header class="app-header">
        <div class="brand">
            <h1>TaskSync</h1>
            <p>Cadastro de Usuário</p>
        </div>
        <nav class="top-nav">
            <a href="index.php">Início</a>
            <a href="cadastrar_tarefa.php">Cadastrar Tarefa</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main class="page-container form-page">
        <section class="form-card">
            <h2>Novo Usuário</h2>
            <form action="salvar_usuario.php" method="post">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" required />

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required />

                <label for="setor">Setor</label>
                <input type="text" id="setor" name="setor" required />

                <button type="submit">Cadastrar Usuário</button>
            </form>
        </section>
    </main>

    <footer class="footer">TaskSync &copy; 2026</footer>
</body>
</html>
