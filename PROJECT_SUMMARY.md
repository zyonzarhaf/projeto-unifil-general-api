# Projeto Unifil General API - Laravel Starter Project

## Overview
This Laravel API project has been created based on the database structure defined in `tables.md`. It follows the same patterns as the reference project `pecuaria-na-mao-general-api`.

## Database Structure

### Tables Created:
1. **users** - Laravel default users table (for authentication)
2. **status** - Status for projects and tasks
3. **metodologias** - Project methodologies
4. **papeis** - User roles in projects
5. **projetos** - Projects
6. **etapas** - Methodology stages
7. **tarefas** - Tasks within projects
8. **comentarios** - Comments on tasks
9. **projetos_users** - Pivot table for project-user-role relationships

## Models Created

All models are in `app/Models/`:
- `User.php` - Extended with relationships
- `Status.php`
- `Metodologia.php`
- `Papel.php`
- `Projeto.php`
- `Etapa.php`
- `Tarefa.php`
- `Comentario.php`

### Model Relationships:
- **Projeto**: belongsTo(Metodologia, Status), hasMany(Tarefa), belongsToMany(User)
- **Tarefa**: belongsTo(Projeto, Status, User), hasMany(Comentario)
- **Comentario**: belongsTo(Tarefa, User)
- **Etapa**: belongsTo(Metodologia)
- **Metodologia**: hasMany(Etapa, Projeto)
- **User**: hasMany(Tarefa, Comentario), belongsToMany(Projeto)

## Controllers Created

All controllers are in `app/Http/Controllers/Api/`:
- `StatusController.php`
- `MetodologiaController.php`
- `PapelController.php`
- `ProjetoController.php`
- `EtapaController.php`
- `TarefaController.php`
- `ComentarioController.php`

### Controller Features:
- Full CRUD operations (index, store, show, update, destroy)
- Uses Spatie Query Builder for filtering, sorting, and including relationships
- Pagination support
- JSON responses
- Validation

## API Routes

All routes are defined in `routes/api.php`:

```
GET    /api/status
POST   /api/status
GET    /api/status/{id}
PUT    /api/status/{id}
DELETE /api/status/{id}

GET    /api/metodologias
POST   /api/metodologias
GET    /api/metodologias/{id}
PUT    /api/metodologias/{id}
DELETE /api/metodologias/{id}

GET    /api/papeis
POST   /api/papeis
GET    /api/papeis/{id}
PUT    /api/papeis/{id}
DELETE /api/papeis/{id}

GET    /api/projetos
POST   /api/projetos
GET    /api/projetos/{id}
PUT    /api/projetos/{id}
DELETE /api/projetos/{id}

GET    /api/etapas
POST   /api/etapas
GET    /api/etapas/{id}
PUT    /api/etapas/{id}
DELETE /api/etapas/{id}

GET    /api/tarefas
POST   /api/tarefas
GET    /api/tarefas/{id}
PUT    /api/tarefas/{id}
DELETE /api/tarefas/{id}

GET    /api/comentarios
POST   /api/comentarios
GET    /api/comentarios/{id}
PUT    /api/comentarios/{id}
DELETE /api/comentarios/{id}
```

## Seeders Created

Seeders in `database/seeders/`:
- `StatusSeeder.php` - Seeds 4 default statuses
- `MetodologiaSeeder.php` - Seeds 4 methodologies (Scrum, Kanban, Waterfall, Agile)
- `PapelSeeder.php` - Seeds 5 roles
- `DatabaseSeeder.php` - Main seeder that calls all others and creates a test user

## Packages Installed

- **Laravel Sanctum** - API authentication
- **Spatie Laravel Query Builder** - Advanced filtering, sorting, and including relationships

## Setup Instructions

1. **Configure Database**:
   ```bash
   # Edit .env file with your database credentials
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=projeto_unifil
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

2. **Run Migrations and Seeders**:
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Start Development Server**:
   ```bash
   php artisan serve
   ```

4. **Test API**:
   ```bash
   curl http://localhost:8000/api/
   ```

## Query Builder Features

All endpoints support:

### Filtering:
```
GET /api/projetos?filter[nome]=Project
GET /api/tarefas?filter[status_id]=1
```

### Sorting:
```
GET /api/projetos?sort=nome
GET /api/tarefas?sort=-data_vencimento
```

### Including Relationships:
```
GET /api/projetos?include=metodologia,status,tarefas
GET /api/tarefas?include=projeto,user,comentarios
```

### Pagination:
```
GET /api/projetos?per_page=20
```

## Next Steps

1. Install and configure database (MySQL/PostgreSQL recommended)
2. Run migrations: `php artisan migrate:fresh --seed`
3. Configure CORS if needed
4. Add authentication middleware to protected routes
5. Customize validation rules as needed
6. Add additional business logic to controllers
7. Create API documentation (consider using Laravel Scribe or similar)

## File Structure

```
projeto-unifil-general-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── ComentarioController.php
│   │           ├── EtapaController.php
│   │           ├── MetodologiaController.php
│   │           ├── PapelController.php
│   │           ├── ProjetoController.php
│   │           ├── StatusController.php
│   │           └── TarefaController.php
│   └── Models/
│       ├── Comentario.php
│       ├── Etapa.php
│       ├── Metodologia.php
│       ├── Papel.php
│       ├── Projeto.php
│       ├── Status.php
│       ├── Tarefa.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_02_000001_create_status_table.php
│   │   ├── 2024_01_02_000002_create_metodologias_table.php
│   │   ├── 2024_01_02_000003_create_papeis_table.php
│   │   ├── 2024_01_03_000001_create_projetos_table.php
│   │   ├── 2024_01_03_000002_create_etapas_table.php
│   │   ├── 2024_01_03_000003_create_tarefas_table.php
│   │   ├── 2024_01_03_000004_create_comentarios_table.php
│   │   └── 2024_01_03_000005_create_projetos_users_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── MetodologiaSeeder.php
│       ├── PapelSeeder.php
│       └── StatusSeeder.php
└── routes/
    └── api.php
```

## Notes

- All controllers follow RESTful conventions
- Models use proper relationships and mass assignment protection
- Migrations are ordered to respect foreign key constraints
- Seeders provide initial data for testing
- The project uses Laravel's default authentication system (can be extended with Sanctum for API tokens)
