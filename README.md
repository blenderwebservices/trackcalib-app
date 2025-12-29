TrackCalib — Registro y seguimiento de calibraciones

Proyecto Laravel + Filament para registrar y hacer seguimiento de trabajos de calibración

Requisitos:
- PHP 8.1+
- Composer
- MySQL / PostgreSQL / SQLite

Pasos rápidos (macOS / zsh):

1) Clonar / entrar en el proyecto

```bash
cd /Users/franc/Herd/trackCalib
```

2) Instalar dependencias

```bash
composer install
```

3) Copiar el `.env` y generar clave

```bash
cp .env.example .env
php artisan key:generate
```

4) Configurar la base de datos en `.env` (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)

5) Ejecutar migraciones

```bash
php artisan migrate
```

6) Instalar Filament (si no está en `composer.json`) y publicar assets

```bash
composer require filament/filament
php artisan filament:install
```

7) Generar recursos Filament (opcional — comandos sugeridos):

```bash
php artisan make:filament-resource Equipment --generate
php artisan make:filament-resource Technician --generate
php artisan make:filament-resource CalibrationJob --generate
```

8) Crear un usuario administrador para Filament (si usas el comando que Filament sugiere)

9) Levantar el servidor localmente

```bash
php artisan serve
```

Descripción rápida del dominio implementado:
- `Equipment`: equipos de detección de gases (nombre, modelo, número de serie, ubicación)
- `Technician`: técnicos que realizan calibraciones
- `CalibrationJob`: trabajo programado/realizado de calibración (equipo, técnico, fechas, estado, notas, certificado)

Archivos incluidos en este repositorio (esqueleto):
- `composer.json` — dependencias mínimas
- `app/Models/*.php` — modelos `Equipment`, `Technician`, `CalibrationJob`
- `database/migrations/*` — migraciones para las tablas
- `README.md` — este archivo

Notas:
- Este repo contiene el esqueleto y las migraciones. Después de `composer install` se recomienda ejecutar los comandos de Filament para crear los recursos (o usar las clases de recurso ya creadas aquí si decide añadirlas manualmente).

Si quieres, puedo: (a) añadir las clases completas de recurso Filament list/create/edit aquí mismo; (b) crear seeders de ejemplo; o (c) ejecutar las migraciones en tu máquina (si me autorizas a ejecutar comandos). ¿Qué prefieres?
