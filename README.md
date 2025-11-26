# Projeto Unifil General API

Laravel API project for project management system.

## Quick Start

1. **Install Dependencies**:
```bash
composer install
```

2. **Configure Environment**:
```bash
cp .env.example .env
php artisan key:generate
```

3. **Setup Database** (edit `.env`):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projeto_unifil
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. **Run Migrations**:
```bash
php artisan migrate:fresh --seed
```

5. **Start Server**:
```bash
php artisan serve
```

## API Endpoints

- `GET /api/` - API info
- `GET /api/status` - List all status
- `GET /api/metodologias` - List all methodologies
- `GET /api/papeis` - List all roles
- `GET /api/projetos` - List all projects
- `GET /api/etapas` - List all stages
- `GET /api/tarefas` - List all tasks
- `GET /api/comentarios` - List all comments

All endpoints support full CRUD operations (GET, POST, PUT, DELETE).

## Query Features

- **Filter**: `?filter[nome]=value`
- **Sort**: `?sort=nome` or `?sort=-nome` (descending)
- **Include**: `?include=metodologia,status`
- **Paginate**: `?per_page=20`

## Example Requests

```bash
# List projects with methodology and status
curl "http://localhost:8000/api/projetos?include=metodologia,status"

# Filter tasks by project
curl "http://localhost:8000/api/tarefas?filter[projeto_id]=1"

# Create new project
curl -X POST http://localhost:8000/api/projetos \
  -H "Content-Type: application/json" \
  -d '{"nome":"New Project","metodologia_id":1,"status_id":1}'
```

## Documentation

See `PROJECT_SUMMARY.md` for complete documentation.
