# Hospital Dr. Raúl Hernández — Sitio Web

> Sitio web institucional del Hospital Dr. Raúl Hernández, ubicado en León, Guanajuato, México. Construido con Laravel 12 + Vue 3 + Tailwind CSS 4.

[![GitHub issues](https://img.shields.io/github/issues/saul-greyna/HospitalHDR?style=flat-square)](https://github.com/saul-greyna/HospitalHDR/issues)
[![GitHub stars](https://img.shields.io/github/stars/saul-greyna/HospitalHDR?style=flat-square)](https://github.com/saul-greyna/HospitalHDR/stargazers)
[![GitHub license](https://img.shields.io/github/license/saul-greyna/HospitalHDR?style=flat-square)](https://github.com/saul-greyna/HospitalHDR/blob/main/LICENSE)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-ff2d20?logo=laravel)](https://laravel.com/)
[![Vue.js](https://img.shields.io/badge/Vue-3.5-4fc08d?logo=vue.js)](https://vuejs.org/)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?logo=php)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.3-06b6d4?logo=tailwindcss)](https://tailwindcss.com/)

**Producción:** [https://hospitalhdr.com](https://hospitalhdr.com)

---

## Tabla de contenidos

- [Acerca del proyecto](#acerca-del-proyecto)
- [Características](#características)
- [Arquitectura](#arquitectura)
- [Tecnologías](#tecnologías)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Requisitos previos](#requisitos-previos)
- [Instalación](#instalación)
- [Uso](#uso)
- [Rutas](#rutas)
- [Base de datos](#base-de-datos)
- [API REST](#api-rest)
- [Sitemap](#sitemap)
- [Variables de entorno](#variables-de-entorno)
- [Deployment](#deployment)
- [Seguridad](#seguridad)
- [Contribución](#contribución)
- [Licencia](#licencia)

---

## Acerca del proyecto

El sitio web institucional del **Hospital Dr. Raúl Hernández** sirve como presencia digital del hospital privado ubicado en 5 de Febrero 724, Zona Centro, León, Guanajuato. Opera desde 1993.

### Funcionalidades principales

- **Página principal** — Estadísticas, doctores destacados, campañas de salud, ubicación con Google Maps
- **Quiénes somos** — Historia, misión, visión, valores institucionales
- **Servicios y laboratorio** — 8 paquetes de servicios médicos con precios y estudios incluidos
- **Directorio médico** — Directorio filtrable y buscable de 50+ doctores
- **Páginas individuales** — Perfil completo de cada médico con foto, especialidad, horario y cédula
- **Farmacia** — Información de Farmacia Lucía y catálogo de medicamentos
- **Gestión de cookies** — Banner de consentimiento con opciones de personalización
- **SEO avanzado** — Schema.org Hospital, OpenGraph, sitemap XML generado por Artisan

---

## Arquitectura

El proyecto sigue el patrón **SPA (Single Page Application)**:

```
Navegador → Hostinger → public_html/ → index.php
    → laravel_HospitalDR/ → Blade view → Vue 3 SPA → Vue Router
```

Laravel sirve una única vista Blade que carga la aplicación Vue. Vue Router maneja toda la navegación del cliente en modo `createWebHistory`.

### Flujo de datos

```text
Laravel (backend)
    ├── Blade templates (entry point)
    ├── Vue 3 SPA (frontend)
    ├── Vue Router (navegación)
    ├── Tailwind CSS (estilos)
    └── MySQL (base de datos)

API REST (microservicio independiente)
    ├── Node.js + Express
    ├── JWT (autenticación)
    └── MySQL
```

---

## Tecnologías

### Backend

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| PHP | ^8.3 | Lenguaje del servidor |
| Laravel | ^13.0 | Framework backend |
| MySQL | 8 | Base de datos |

### Frontend

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| Vue.js | ^3.5.29 | UI framework (SPA) |
| Vue Router | ^5.1.0 | Navegación del cliente |
| Vite | ^7.0.7 | Build tool |
| Tailwind CSS | ^4.3.0 | Framework CSS |
| Axios | ^1.11.0 | HTTP client |

### API REST (microservicio)

| Tecnología | Propósito |
|------------|-----------|
| Node.js + Express | Framework web |
| MySQL2 | Driver de base de datos |
| JSON Web Tokens | Autenticación |
| bcryptjs | Hashing de contraseñas |

### Infraestructura

| Tecnología | Propósito |
|------------|-----------|
| Docker + Docker Compose | Desarrollo containerizado |
| GitHub Actions | CI/CD automatizado |
| Hostinger | Hosting de producción |

---

## Estructura del proyecto

```
HospitalHDR/
├── .github/workflows/
│   └── deploy.yml                    # CI/CD producción
├── app/
│   ├── Console/Commands/
│   │   └── GenerateSitemap.php       # Comando Artisan personalizado
│   ├── Http/Middleware/
│   │   └── ValidateCookieConsent.php # Middleware cookies
│   ├── Models/
│   │   ├── Doctor.php
│   │   ├── Especialidad.php
│   │   ├── CategoriaEspecialidad.php
│   │   ├── Servicio.php
│   │   └── Estudio.php
├── database/
│   ├── migrations/                   # 20 migraciones
│   └── seeders/
│       ├── DoctorSeeder.php
│       ├── EspecialidadSeeder.php
│       └── ServicioSeeder.php
├── public/
│   ├── icons/                        # Favicons, SVGs
│   ├── images/                       # Imágenes del sitio
│   ├── video/                        # Video institucional
│   ├── sitemap.xml                   # Sitemap generado
│   ├── robots.txt
│   └── llms.txt                      # Contexto para LLMs
├── resources/
│   ├── css/app.css                   # Tailwind + fuente Aeonik
│   ├── fonts/Aeonik/                 # Fuente personalizada (7 pesos)
│   ├── js/
│   │   ├── App.vue                   # Componente raíz
│   │   ├── layouts/Main.vue          # Layout (Header + RouterView + Footer)
│   │   ├── router/index.js           # 7 rutas con lazy loading
│   │   ├── views/
│   │   │   ├── Home.vue              # Página principal
│   │   │   ├── Nosotros.vue          # Quiénes somos
│   │   │   ├── ServiciosLaboratorio.vue
│   │   │   ├── DirectorioMedico.vue  # Directorio con filtros
│   │   │   ├── Medicos.vue           # Perfil individual doctor
│   │   │   ├── Farmacia.vue
│   │   │   └── NotFound.vue          # 404
│   │   ├── components/
│   │   │   ├── Header.vue            # Navegación responsive
│   │   │   ├── Footer.vue
│   │   │   ├── CookieBanner.vue
│   │   │   └── CookieSettings.vue
│   │   ├── composables/
│   │   │   └── useCookies.js
│   │   └── data/
│   │       ├── doctores.js           # Datos de 50+ doctores (786 líneas)
│   │       └── directorioState.js
│   ├── structured-data/hospital/
│   │   └── organization.json         # Schema.org Hospital
│   └── views/
│       └── components/main.blade.php # Shell HTML con meta tags
├── routes/web.php                    # Rutas Laravel + 410 Gone
├── Dockerfile                        # PHP 8.3-fpm + Node 24
├── docker-compose.yml                # 3 servicios: app, mysql, phpmyadmin
├── artisan
├── composer.json
└── vite.config.js
```

---

## Requisitos previos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (incluye Docker Compose)

Para ejecución sin Docker (opcional): PHP ≥ 8.3, Composer 2, Node.js ≥ 18, npm y MySQL 8.

---

## Instalación

### Desarrollo local con Docker

```bash
# 1. Clonar
git clone https://github.com/saul-greyna/HospitalHDR.git
cd HospitalHDR

# 2. Configurar entorno
cp .env.example .env
```

Revisa `.env`. Los valores por defecto de `.env.example` ya están alineados con `docker-compose.yml` para desarrollo local:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=u932571146_HospitalDR
DB_USERNAME=root
DB_PASSWORD=root
DB_ROOT_PASSWORD=root
```

```bash
# 3. Levantar contenedores (construye la imagen e instala dependencias).
# El entrypoint genera APP_KEY y ejecuta las migraciones automáticamente.
docker compose up -d --build

# 4. (Opcional) Cargar datos de ejemplo
# docker compose exec app php artisan db:seed
```

Servicios disponibles:

| Servicio | URL |
|----------|-----|
| App (Laravel) | http://localhost:8000 |
| Vite (HMR) | http://localhost:5173 |
| phpMyAdmin | http://localhost:8080 |
| MySQL | `localhost:3306` |

### Desarrollo local sin Docker (opcional)

```bash
# Clonar
git clone https://github.com/saul-greyna/HospitalHDR.git
cd HospitalHDR

# Instalar dependencias
composer install
npm install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar MySQL local en .env, luego:
php artisan migrate

# Ejecutar todo (servidor + queue + Vite)
composer run dev
```

---

## Uso

Comandos con Docker (contenedor `app`):

| Comando | Descripción |
|---------|-------------|
| `docker compose up -d --build` | Levantar/reconstruir entorno de desarrollo |
| `docker compose logs -f app` | Ver logs de Laravel/Vite |
| `docker compose exec app php artisan <comando>` | Ejecutar comandos Artisan |
| `docker compose exec app php artisan test --compact` | Ejecutar pruebas |
| `docker compose exec app npm run build` | Build de producción (→ `public/build/`) |
| `docker compose exec app php artisan sitemap:generate --url=https://hospitalhdr.com` | Generar sitemap |
| `docker compose down` | Detener contenedores |

> Si ves `500` y el log muestra `No application encryption key has been specified`, falta `APP_KEY`: ejecuta `docker compose exec app php artisan key:generate`. Si cambias dependencias o el Dockerfile, reconstruye con `docker compose up -d --build`.

---

## Rutas

| Ruta | Vista | Descripción |
|------|-------|-------------|
| `/` | Home.vue | Página principal |
| `/quienes-somos` | Nosotros.vue | Información institucional |
| `/servicios` | ServiciosLaboratorio.vue | Servicios y paquetes médicos |
| `/directorio-medico` | DirectorioMedico.vue | Directorio filtrable de doctores |
| `/directorio-medico/:slug` | Medicos.vue | Perfil individual de doctor |
| `/farmacia` | Farmacia.vue | Farmacia Lucía |

---

## Base de datos

MySQL con entidades principales:

| Tabla | Descripción |
|-------|-------------|
| `doctores` | Información de médicos |
| `especialidades` | Especialidades médicas |
| `categorias_especialidad` | Categorías (Clínicas, Quirúrgicas, etc.) |
| `estudios` | Estudios de laboratorio |
| `servicios` | Paquetes de servicios |
| `servicio_estudio` | Relación muchos a muchos servicio-estudio |

---

## API REST

Microservicio independiente en el directorio `api/`:

```bash
cd api
npm install
npm run dev
```

Endpoints principales:

| Endpoint | Descripción |
|----------|-------------|
| `/api/auth` | Autenticación JWT |
| `/api/doctores` | CRUD de doctores |

Requiere su propio archivo `api/.env` (independiente de Laravel).

---

## Sitemap

```bash
docker compose exec app php artisan sitemap:generate --url=https://hospitalhdr.com
```

Genera `public/sitemap.xml` con rutas estáticas y todos los slugs de doctores. Sin Docker, usa `php artisan sitemap:generate --url=https://hospitalhdr.com`.

---

## Variables de entorno

### Desarrollo (`.env`)

| Variable | Descripción |
|----------|-------------|
| `APP_KEY` | Clave de Laravel |
| `DB_HOST` | Host de MySQL |
| `DB_DATABASE` | Nombre de la base de datos |
| `DB_USERNAME` | Usuario de MySQL |
| `DB_PASSWORD` | Contraseña de MySQL |

### Producción (GitHub Actions Secrets)

| Secreto | Descripción |
|---------|-------------|
| `HOSTINGER_HOST` | Host de Hostinger |
| `HOSTINGER_PORT` | Puerto SSH |
| `HOSTINGER_USER` | Usuario SSH |
| `HOSTINGER_SSH_KEY` | Clave SSH privada |
| `APP_KEY` | Clave de Laravel |
| `DB_DATABASE` | Base de datos |
| `DB_USERNAME` | Usuario MySQL |
| `DB_PASSWORD` | Contraseña MySQL |

---

## Deployment

El deployment se ejecuta via **GitHub Actions** al hacer push a la rama `production`:

1. Checkout del código
2. Build de frontend (`npm ci && npm run build`)
3. Lint PHP
4. SSH a Hostinger + rsync de archivos
5. Generar `.env` de producción desde Secrets
6. `composer install --no-dev`
7. Preparar directorios de storage
8. Limpiar y reconstruir caches de Laravel
9. Ejecutar migraciones

No hay un health check HTTP contra `https://hospitalhdr.com` al final: Hostinger
responde `429` de forma persistente a las IP de los runners de GitHub Actions, asi
que esa consulta desde CI nunca es una señal fiable. La verificacion del despliegue
se hace en el servidor, donde cada comando va encadenado con `&&` dentro del mismo
SSH y `php artisan optimize` bootea la app completa contra el codigo recien subido.

---

## Seguridad

Nunca subir al repositorio:

- `.env` con credenciales reales
- Claves privadas SSH
- APP_KEY
- Secretos JWT
- Credenciales de MySQL
- Tokens de acceso

---

## Contribución

Las contribuciones son bienvenidas. Para cambios grandes, por favor abre un issue primero.

1. Haz fork del repositorio
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Haz commit de tus cambios (`git commit -m 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

---

## Licencia

Distribuido bajo la licencia MIT. Consulta `LICENSE` para más información.

---

**Desarrollado por [Saul Greyna](https://github.com/saul-greyna)**
