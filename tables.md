# Comentarios
- id INT PK
- tarefa_id INT FK -> tarefas
- usuario_id INT FK -> usuarios
- conteudo string
- created_at datetime
- updated_at datetime

# Tarefas:
id INT PK
projeto_id INT FK -> projetos
status_id INT FK -> status
usuario_id INT FK -> usuarios
nome string
descricao string
data_inicio date
data_fim date
data_vencimento date
created_at datetime
updated_at datetime

# Status
id INT PK
nome string

# Projetos
id INT PK
metodologia_id INT FK -> metodologias
status_id INT FK -> status
nome string
descricao string
data_inicio string
data_fim string
data_vencimento date
created_at datetime
updated_at datetime

# Metodologias
id INT PK
nome string

# Etapas
id INT PK
nome string
metodologia_id INT FK -> metodologias
duracao date
data_inicio date
data_fim date
created_at datetime
updated_at datetime

# Usuarios
id INT PK
nome string
sobrenome string
username string
email string
senha string

# ProjetosUsuarios
id INT PK
usuario_id INT FK -> usuarios
projeto_id INT FK -> projetos
papel_id INT FK -> papeis

# Papeis
id INT PK
nome string
