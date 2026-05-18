# TaskSync - Gerenciador de Tarefas

TaskSync é uma aplicação simples de gerenciamento de tarefas para controle interno de projetos corporativos.

## Funcionalidades
- Cadastro de usuários
- Cadastro e edição de tarefas vinculadas a usuários
- Visualização de tarefas por status: A Fazer, Fazendo, Concluído
- Atualização de status e exclusão de tarefas
- Interface responsiva e organizada em colunas

## Como usar
1. Importe o arquivo `sql/tasksync.sql` no seu gerenciador MySQL (phpMyAdmin, MySQL Workbench, etc.).
2. Ajuste os dados de conexão em `db.php` se necessário.
3. Inicie o Apache + MySQL (por exemplo, XAMPP).
4. Acesse pelo navegador: `http://localhost/TASKSYNC/index.php`
5. Utilize as telas:
   - Cadastro de Usuário
   - Cadastro de Tarefa
   - Gerenciamento de Tarefas

## Observações
- Não há autenticação de login.
- Todos os campos de cadastro são obrigatórios.
- As tarefas são exibidas em colunas conforme o status.
- Botões de editar, excluir e alterar status estão disponíveis em cada card de tarefa.

## Usuário inicial
- Nome: Admin TaskSync
- E-mail: admin@tasksync.com
- Setor: Administração

## Estrutura de arquivos
- `index.php` - página inicial e navegação
- `cadastrar_usuario.php` - cadastro de usuário
- `cadastrar_tarefa.php` - cadastro de tarefa
- `gerenciar_tarefas.php` - quadro de tarefas por status
- `editar_tarefa.php` - edição de tarefa
- `db.php` - conexão com banco de dados
- `styles.css` - estilos da interface
- `scripts.js` - scripts do frontend
- `sql/tasksync.sql` - script de criação do banco de dados
- `docs/der.md` - diagrama entidade-relacionamento
- `docs/caso_de_uso.md` - caso de uso
