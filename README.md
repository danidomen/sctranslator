<p align="center">
  <img src="https://sctranslator.danidomen.com/logo_sct_256.png" alt="Star Citizen Translator" width="128">
</p>

# Star Citizen Translation Tool (SCTranslator)

Herramienta de localización comunitaria para **Star Citizen**. Permite ver, editar y descargar traducciones del juego, tanto las globales mantenidas por la comunidad como catálogos personalizados por cuenta.

## Características

- **Traducciones globales**: Catálogo oficial de la comunidad con múltiples idiomas.
- **Cuentas de traducción**: Crear catálogos propios, públicos o privados.
- **Editor**: Interfaz para editar traducciones por locale (idioma).
- **Descarga**: Exportar traducciones en formato `.ini.txt` para aplicar en el juego.
- **Autenticación**: Login/registro con Laravel Breeze, roles (admin, editor, review) por cuenta.
- **Legacy**: Migración de cuentas con tokens (admin_token, review_token) a usuarios.
- **Cloudflare Turnstile**: Protección anti-bot en formularios de auth.
- **Dashboard**: Gestión de cuentas, miembros, locales y visibilidad pública/privada.
- **API**: Consulta y edición de datos vía AJAX.

## Requisitos

- PHP 8.2+
- MySQL
- Composer
- Node.js y npm (para compilar assets)
- Claves de [Cloudflare Turnstile](https://dash.cloudflare.com/?to=/:account/turnstile) (opcional, configurable)

## Instalación

```powershell
# Clonar repositorio
git clone https://github.com/tu-usuario/sctranslator.git
cd sctranslator

# Instalar dependencias PHP
composer install

# Copiar y configurar entorno
copy .env.example .env
php artisan key:generate

# Configurar .env (DB_*, APP_URL, TURNSTILE_* si aplica)

# Ejecutar migraciones
php artisan migrate

# Instalar dependencias Node y compilar assets
npm install
npm run production
```

## Compilación de assets (Laravel Mix)

El proyecto usa **Laravel Mix** para compilar CSS y JavaScript. Los archivos fuente están en `resources/` y se generan en `public/`.

| Origen | Destino |
|--------|---------|
| `resources/css/app.css` (Tailwind + estilos propios) | `public/css/app.css` |
| `resources/js/app.js` | `public/js/app.js` |

**Comandos:**

```powershell
# Desarrollo (sin minificar, con source maps)
npm run development

# Producción (minificado, optimizado)
npm run production

# Modo watch (recarga al cambiar archivos)
npm run watch
```

**Importante:** Para desplegar en producción hay que ejecutar `npm run production` antes de subir. Lo que se sirve al usuario son los archivos compilados en `public/css/` y `public/js/`; las carpetas `resources/css` y `resources/js` solo se usan en tiempo de build.

## Configuración

Variables relevantes en `.env`:

| Variable | Descripción |
|----------|-------------|
| `APP_URL` | URL base de la aplicación |
| `DB_*` | Conexión MySQL |
| `TURNSTILE_SITE_KEY` | Clave pública de Cloudflare Turnstile |
| `TURNSTILE_SECRET_KEY` | Clave secreta |
| `TURNSTILE_ENABLED` | `true`/`false` para activar/desactivar Turnstile |

## Rutas principales

| Ruta | Descripción |
|------|-------------|
| `/` | Portada, traducciones globales |
| `/edit/{locale}/{hash}/{token?}` | Editor de traducciones |
| `/dashboard` | Panel de cuentas (autenticado) |
| `/public-catalogs` | Listado de catálogos públicos |
| `/download` | Descarga de traducciones |

## Comandos Artisan

| Comando | Descripción |
|---------|-------------|
| `php artisan cache:generate` | Regenerar datos de caché (locales, cuentas) |
| `php artisan translation-accounts:cleanup-inactive` | Eliminar cuentas sin actividad en X meses (por defecto 6) |
| `php artisan translation-accounts:cleanup-inactive --dry-run` | Simular limpieza sin borrar |

Otros comandos disponibles para importar registros, traducción automática, glosario, etc.

## Tecnologías

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Blade, Tailwind CSS, Bootstrap 5, Alpine.js, jQuery
- **Auth:** Laravel Breeze
- **Base de datos:** MySQL
- **Build:** Laravel Mix (PostCSS, Tailwind, Autoprefixer)

## Estructura de datos principal

- `translation_accounts`: Cuentas de traducción (global o personalizadas)
- `translation_account_records`: Registros por cuenta, locale y tag
- `translation_account_users`: Relación usuarios–cuentas con roles (admin, editor, review)
- `translation_records`: Registros globales (tabla base)
- `translation_locales`: Idiomas soportados

## Disclaimer

Este es un sitio de fans no oficial, no afiliado a Cloud Imperium. El contenido del sitio que no sea de su autor o usuarios es propiedad de sus respectivos dueños. Star Citizen®, Roberts Space Industries® y Cloud Imperium® son marcas registradas de Cloud Imperium Rights LLC.

## Licencia

[MIT](https://opensource.org/licenses/MIT)
