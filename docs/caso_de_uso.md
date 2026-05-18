# Caso de Uso - Gerenciamento de Tarefas

Atores:
- Administrador / Usuário do sistema

Principais casos de uso:

1. Cadastrar Usuário
- O usuário acessa a tela de cadastro.
- Preenche nome, e-mail e setor.
- O sistema persiste o usuário no banco.

2. Cadastrar Tarefa
- O usuário acessa a tela de cadastro de tarefas.
- Seleciona o usuário responsável.
- Informa descrição, setor e prioridade.
- O sistema salva a tarefa com status inicial "a fazer".

3. Visualizar Tarefas por Status
- O usuário acessa a tela de gerenciamento.
- O sistema exibe as tarefas em três colunas: A Fazer, Fazendo, Concluído.

4. Atualizar Tarefa
- O usuário seleciona editar em um card de tarefa.
- Altera campos obrigatórios.
- O sistema atualiza a tarefa no banco.

5. Excluir Tarefa
- O usuário seleciona excluir em um card.
- O sistema remove a tarefa.

6. Alterar Status da Tarefa
- O usuário troca o status usando o botão de ação.
- A tarefa é movida para a coluna correspondente.
