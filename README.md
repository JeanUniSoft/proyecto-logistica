# Proyecto Logística Integral Perú

Ambiente de desarrollo con Docker para el sistema de consulta de envíos de
Logística Integral Perú. Levanta un servidor web (Apache + PHP 8.4) y una base
de datos MySQL 8.4 con un solo comando, sin instalar Apache, PHP ni MySQL en la
computadora.

Evaluación final del curso Herramientas de Desarrollo (UTP).

## Integrantes

- Carbonel Del Castillo José Eduardo
- Chávez Alarcón Andrea Del Pilar
- Chuqui Li Violeta 
- Sanchez Cabrera Javier Jean Piere 
- Vargas Rojas Francisco Javier

## Arquitectura

| Componente    | Detalle                                                        |
|---------------|----------------------------------------------------------------|
| Servidor web  | Contenedor `web-logistica`, imagen `logistica-web:1.0`         |
| Base de datos | Contenedor `mysql-logistica`, imagen `mysql:8.4`               |
| Red           | `logistica-network`                                            |
| Volumen       | `logistica-data`, montado en `/var/lib/mysql`                  |
| Código fuente | Bind mount de `./www` hacia `/var/www/html`                    |
| Datos iniciales | `database/init.sql`: tabla `envios` con 10 registros         |

## Requisitos

- Docker Desktop (incluye Docker Compose)
- Git

## Configuración

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/JeanUniSoft/proyecto-logistica.git
   cd proyecto-logistica
   ```

2. Crear el archivo de variables a partir de la plantilla:

   ```bash
   cp .env.example .env
   ```

3. Abrir `.env` y cambiar las contraseñas. El archivo `.env` no se sube a GitHub.

| Variable              | Propósito                              |
|-----------------------|----------------------------------------|
| `MYSQL_ROOT_PASSWORD` | Contraseña del administrador de MySQL  |
| `MYSQL_DATABASE`      | Nombre de la base de datos             |
| `MYSQL_USER`          | Usuario de la aplicación               |
| `MYSQL_PASSWORD`      | Contraseña de la aplicación            |
| `WEB_PORT`            | Puerto publicado del servidor web      |
| `MYSQL_PORT`          | Puerto publicado de MySQL              |

## Levantar el ambiente

```bash
docker compose up -d --build
```

El servicio web espera a que MySQL esté saludable antes de iniciar.

## Direcciones de acceso

| Qué                 | Dirección                          |
|---------------------|------------------------------------|
| Página principal    | http://localhost:8090              |
| Consulta de envíos  | http://localhost:8090/envios.php   |
| MySQL desde el host | `localhost:3308`, base `logistica_db`, usuario `developer` |

## Comandos de administración

```bash
docker compose ps                 # estado de los contenedores
docker compose logs -f mysql      # logs de MySQL en vivo
docker compose stop               # detener sin borrar
docker compose start              # volver a encender
docker compose down               # borrar contenedores y red (los datos se conservan)
docker exec -it web-logistica bash
docker exec -it mysql-logistica mysql -u developer -p logistica_db
```

## Persistencia de datos

Los datos de MySQL se guardan en el volumen `logistica-data`, fuera del
contenedor.

| Comando                  | Contenedores y red | Volumen     | Datos        |
|--------------------------|--------------------|-------------|--------------|
| `docker compose down`    | Se eliminan        | Se conserva | Se conservan |
| `docker compose down -v` | Se eliminan        | Se elimina  | Se pierden   |

`database/init.sql` solo se ejecuta cuando el volumen está vacío. Después de un
`down -v`, el siguiente `up` vuelve a crear la tabla con los 10 registros
iniciales.

## Estructura

```
proyecto-logistica/
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .gitignore
├── .env.example
├── README.md
├── database/
│   └── init.sql
└── www/
    ├── index.html
    └── envios.php
```