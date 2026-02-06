# Mini Gestor de Tareas (Task Manager)

Aplicacion full stack para gestion de tareas con autenticacion, API REST, base de datos PostgreSQL y notificaciones en tiempo real por WebSockets.

## Requisitos

- Docker y Docker Compose

## Ejecutar con Docker

1. **Clonar y entrar al proyecto**
```bash
cd POSTULACION
```

2. **Levantar todos los servicios**
```bash
docker compose up --build
```

Servicios disponibles:
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8080
- **WebSocket**: ws://localhost:8081
- **PostgreSQL**: puerto 5432

## Base de datos

- Script de inicializacion: [backend/database/init.sql](backend/database/init.sql)
- Se ejecuta automaticamente al iniciar la base con Docker Compose.