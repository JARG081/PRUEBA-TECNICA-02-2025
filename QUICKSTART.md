# Mini Gestor de Tareas - Detalles

## Descripcion

Aplicacion full stack para gestion de tareas con autenticacion, API REST, base de datos PostgreSQL y notificaciones en tiempo real por WebSockets.

## Tecnologias y herramientas

### Backend (PHP)
- Slim PHP 4 con arquitectura en capas
- API REST con JWT
- PostgreSQL
- WebSockets con Ratchet
- Tests con PHPUnit
- Docker

### Frontend (React)
- React 18 con Hooks
- Redux Toolkit
- React Router
- Notificaciones en tiempo real (WebSocket)
- Tests con Jest y React Testing Library
- Docker

### Adicionales
- Docker Compose para el stack
- CORS configurado
- Seguridad (JWT, hash de passwords, validaciones)

## Comandos utiles

### Ver logs en tiempo real
```bash
docker compose logs -f
```

### Detener servicios
```bash
docker compose down
```

### Rebuild
```bash
docker compose up --build
```

### Ejecutar tests

Backend:
```bash
docker compose exec backend composer test
```

Frontend:
```bash
docker compose exec frontend npm test
```

### Puerto ocupado
Editar `docker-compose.yml` y cambiar los puertos que causan conflicto.

## Scripts de base de datos

- Script de inicializacion: [backend/database/init.sql](backend/database/init.sql)
- Se ejecuta automaticamente al iniciar la base con Docker Compose.

## API Endpoints

### Publicos

#### Registro
```http
POST /api/register
Content-Type: application/json

{
	"name": "Juan Perez",
	"email": "juan@example.com",
	"password": "password123"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
	"email": "juan@example.com",
	"password": "password123"
}
```

Respuesta:
```json
{
	"success": true,
	"message": "Login successful",
	"data": {
		"token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
		"token_type": "Bearer",
		"expires_in": 3600,
		"user": {
			"id": 1,
			"name": "Juan Perez",
			"email": "juan@example.com"
		}
	}
}
```

### Protegidos (Requieren token JWT)

Agregar header: `Authorization: Bearer <token>`

#### Listar tareas
```http
GET /api/tasks
GET /api/tasks?status=pending
```

#### Crear tarea
```http
POST /api/tasks
Content-Type: application/json

{
	"title": "Mi primera tarea",
	"description": "Descripcion de la tarea",
	"status": "pending"
}
```

#### Actualizar tarea
```http
PUT /api/tasks/{id}
Content-Type: application/json

{
	"title": "Titulo actualizado",
	"description": "Nueva descripcion",
	"status": "in_progress"
}
```

#### Eliminar tarea
```http
DELETE /api/tasks/{id}
```

### Health Check
```http
GET /health
```

## WebSockets

El servidor WebSocket envia notificaciones en tiempo real cuando:
- Se crea una nueva tarea
- Se actualiza una tarea existente

### Conexion desde el cliente

```javascript
const ws = new WebSocket('ws://localhost:8081');

ws.onopen = () => {
	// Autenticar con user_id
	ws.send(JSON.stringify({
		type: 'auth',
		user_id: 1
	}));
};

ws.onmessage = (event) => {
	const data = JSON.parse(event.data);

	if (data.type === 'task_created') {
		console.log('Nueva tarea:', data.task);
	} else if (data.type === 'task_updated') {
		console.log('Tarea actualizada:', data.task);
	}
};
```

## Base de datos

### Esquema

**Tabla `users`**
- id (SERIAL PRIMARY KEY)
- name (VARCHAR)
- email (VARCHAR UNIQUE)
- password_hash (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

**Tabla `tasks`**
- id (SERIAL PRIMARY KEY)
- user_id (INTEGER FK -> users.id)
- title (VARCHAR)
- description (TEXT)
- status (VARCHAR: 'pending' | 'in_progress' | 'done')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

## Seguridad

- Contrasenas hasheadas con bcrypt
- JWT con expiracion configurable
- Middleware de autenticacion
- Validacion de inputs
- CORS configurado
- Proteccion contra SQL injection (prepared statements)
- No expone informacion sensible en respuestas

## Pantallas de la aplicacion

1. **Login** - Autenticacion de usuarios
2. **Register** - Registro de nuevos usuarios
3. **Task List** - Lista de tareas con filtros por estado
4. **Create Task** - Formulario para crear tareas
5. **Edit Task** - Formulario para editar tareas existentes

## Autor

Desarrollado como prueba tecnica Full Stack
Jose Manuel Benavides Gutierrez
