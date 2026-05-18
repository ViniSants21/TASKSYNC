# DER - Diagrama Entidade-Relacionamento

Entidades:
- Usuario
- Tarefa

Relacionamento:
- Um usuário pode ter várias tarefas.
- Cada tarefa pertence a um único usuário.

Modelo lógico:

Usuario (1) --- (N) Tarefa

Atributos de Usuario:
- id
- nome
- email
- setor
- data_criacao

Atributos de Tarefa:
- id
- usuario_id
- descricao
- setor
- prioridade
- data_cadastro
- status

Exemplo de representação:

```
+------------+          +--------------+
|  Usuarios  |          |   Tarefas    |
+------------+          +--------------+
| id         |<-------- | usuario_id   |
| nome       |          | id           |
| email      |          | descricao    |
| setor      |          | setor        |
| data_criacao|         | prioridade   |
+------------+          | data_cadastro|
                        | status       |
                        +--------------+
```
