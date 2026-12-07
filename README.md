# MaxNBob

MaxNBob es una aplicación web de adiestramiento canino. Los clientes pueden buscar servicios, registrar a sus perros y gestionar sus reservas. Los adiestradores pueden publicar servicios, configurar su disponibilidad y consultar su agenda. La aplicación también incluye un cuestionario que sugiere razas según el estilo de vida del usuario.

## Puesta en marcha

Instala Docker con Docker Compose y ejecuta estos comandos desde la raíz del proyecto.

```bash
docker compose up --build -d
```

- Aplicación: http://localhost:8080
- phpMyAdmin: http://localhost:8081. Usa `maxnbob` como usuario y `maxnbob_local` como contraseña con la configuración predeterminada.

Docker Compose inicia PHP 8.4 con Apache y MySQL 8.4. MySQL carga `database/esquema.sql` al crear el volumen de datos por primera vez. Puedes cambiar los puertos y las contraseñas locales mediante `APP_PORT`, `PMA_PORT`, `MYSQL_PASSWORD` y `MYSQL_ROOT_PASSWORD` en un archivo `.env` en la raíz.

Para detener los servicios y conservar los datos, ejecuta `docker compose down`.

## Pruebas

Con PHP 8.4 CLI instalado, ejecuta desde la raíz del proyecto:

```bash
php tests/unitarias.php
php tests/funcionales.php
```

Las pruebas funcionales requieren la extensión DOM y arrancan su propio servidor PHP en un puerto local temporal.

## Estructura

| Ruta | Contenido |
| --- | --- |
| `app/` | Controladores, modelos y conexión a la base de datos |
| `config/` | Configuración de la base de datos y rutas |
| `database/` | Esquema inicial y migraciones SQL |
| `public/` | Punto de entrada, vistas y recursos estáticos |
| `tests/` | Pruebas unitarias y funcionales |
