# Sistema de Gestión de Documentos con Marca de Agua

Aplicación full-stack para gestionar contratos en PDF y aplicar marcas de agua mediante un microservicio en Python.

## Stack

- Backend: Laravel 12 + PHP 8.2 + PostgreSQL 15
- Microservicio: Python 3.11 + FastAPI + PyMuPDF + Pillow + python-magic + aiofiles
- Nombre de la aplicación: Gestor de Documentos
- Frontend: Laravel Blade + Tailwind CSS
- Infraestructura: Docker + Docker Compose

## Requisitos

- Docker Desktop en ejecución
- Docker Compose

## Estructura

```
.
├── docker-compose.yml
├── README.md
├── python-service/
│   ├── Dockerfile
│   ├── requirements.txt
│   └── app/
│       ├── main.py
│       ├── api/watermark.py
│       ├── services/watermark_service.py
│       └── core/config.py
└── laravel-app/
    ├── Dockerfile
    ├── php.ini
    ├── .env.example
    └── ...
```

## Ejecución paso a paso

1. Copiar el archivo de variables de entorno:

```bash
cd laravel-app
cp .env.example .env
cd ..
```

2. Construir y levantar los contenedores:

```bash
docker compose up -d --build
```

> El contenedor `app` genera automáticamente la `APP_KEY` al arrancar si detecta el valor de ejemplo (`base64:dummykeyreplacethisinproduction`). No es necesario ejecutar `key:generate` manualmente en el despliegue inicial.

3. Ejecutar migraciones y sembrar los usuarios de prueba:

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

4. Abrir la aplicación en el navegador:

```
http://localhost:8000
```

## Usuarios precargados

| Email | Contraseña |
|---|---|
| usuario1@example.com | password |
| usuario2@example.com | password |
| usuario3@example.com | password |

## Funcionalidades

- Login con usuarios precargados.
- Listado de documentos del usuario autenticado con paginación.
- Registro de documentos PDF con imagen de marca de agua PNG/JPG.
- Procesamiento de marca de agua centrada y semitransparente en todas las páginas del PDF.
- Descarga del PDF procesado a través de un controlador que valida la propiedad.
- Eliminación del documento y sus archivos físicos.
- Manejo de errores cuando el servicio Python no está disponible o falla; en ese caso no se registra el documento ni se guardan archivos.

## Tests

Ejecutar la suite de tests dentro del contenedor:

```bash
docker compose exec app php artisan test
```

Los tests incluyen verificación del flujo completo de subida de documentos y del comportamiento ante fallos del microservicio Python. Se ejecutan sobre SQLite en memoria, por lo que no afectan la base de datos de PostgreSQL.

## Comandos útiles

Ver estado de los contenedores:

```bash
docker compose ps
```

Ver logs:

```bash
docker compose logs app --tail 50
docker compose logs python-service --tail 50
docker compose logs db --tail 30
```

Reiniciar servicios:

```bash
docker compose restart
```

Detener y eliminar contenedores:

```bash
docker compose down
```

Detener y eliminar contenedores junto con la base de datos:

```bash
docker compose down -v
```

Reconstruir una imagen específica:

```bash
docker compose build --no-cache app
docker compose build --no-cache python-service
```

## Solución de problemas

### Regenerar la `APP_KEY`

Si Laravel muestra un error relacionado con la clave de cifrado, o si necesitas forzar una nueva `APP_KEY`, limpia el valor del archivo `.env` dentro del contenedor y genera una nueva clave:

```bash
docker compose exec app sh -c 'sed -i "s/^APP_KEY=.*/APP_KEY=/" /var/www/html/.env && unset APP_KEY && php artisan key:generate'
```

> Es necesario `unset APP_KEY` porque Docker inyecta la variable en el entorno del contenedor; si no se elimina, `key:generate` mostrará *"APP_KEY is already present in the environment"*.

## Consideraciones adicionales

- El archivo `laravel-app/.env` se genera a partir de `.env.example`.
- Los directorios `vendor/`, `node_modules/` y `storage/` se generan dentro del contenedor.
- El microservicio Python no está expuesto al host por seguridad. Laravel se comunica con él internamente a través de la red Docker mediante la URL `http://python-service:8000`.
- Los archivos se almacenan en el disco `local` de Laravel y solo se pueden descargar a través del controlador validando la propiedad del documento.
- El listado de documentos utiliza DataTables para búsqueda, ordenamiento y paginación del lado del cliente.

## URLs

- Aplicación: http://localhost:8000
