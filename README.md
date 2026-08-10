# Second Stage PHP — Sistema de Evaluaciones

Aplicación web para el proceso de evaluación del **Premio BritCham Argentina al Liderazgo Sostenible**. Permite a un jurado (jueces y auditores) evaluar las propuestas inscritas en el sitio WordPress de los premios.

Es una migración del sistema original **React 18 + Firebase** a **PHP + MySQL** puro (sin Composer, sin framework).

---

## Tabla de contenidos

- [Características](#características)
- [Roles de usuario](#roles-de-usuario)
- [Tecnologías](#tecnologías)
- [Arquitectura](#arquitectura)
- [Instalación local](#instalación-local)
- [Deploy en producción](#deploy-en-producción)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Base de datos](#base-de-datos)
- [Pipeline de datos y caché](#pipeline-de-datos-y-caché)
- [Rutas](#rutas)
- [Mantenimiento](#mantenimiento)

---

## Características

- **3 formularios de evaluación** con guardado parcial (borrador) y final (envío):
  - Formulario de evaluación: 4 criterios (máx. 100 pts) + menciones diversidad y clima
  - Reporte de sostenibilidad: 21 criterios (máx. 48 pts)
  - Reporte integrado: 8 criterios (máx. 24 pts)
- **Carga de datos previos**: si el juez ya guardó una evaluación, el formulario se pre-llena
- **Vista de detalle** de cada propuesta con las preguntas del formulario, enlaces a adjuntos, estado de completitud y advertencia de preguntas faltantes
- **Autenticación completa**: login, logout, cambio de contraseña forzado en primer acceso, contraseñas cifradas de forma reversible (sodium)
- **Panel de administración**: alta/edición/eliminación de jueces y auditores, asignación de categorías, reenvío de credenciales por email, ranking por categoría (gráfico + PDF), backup, y zona de mantenimiento
- **Ranking por categoría** calculado dinámicamente (UNION ALL + AVG) con gráfico de torta (Chart.js) y exportación a PDF (FPDF)
- **Backup**: exportación de las tablas de evaluación a CSV en un ZIP (BOM UTF-8, listo para Excel)
- **Caché de la API** con TTL, fingerprint MD5 y soporte gzip para minimizar llamadas al servidor WordPress

---

## Roles de usuario

| Rol         | Código | Permisos                                                                           |
| ----------- | ------ | ---------------------------------------------------------------------------------- |
| **Admin**   | `0`    | Ve **todo**, evalúa, gestiona usuarios, ranking, backup, zona de peligro           |
| **Juez**    | `1`    | Ve y evalúa solo las propuestas de sus categorías asignadas                        |
| **Auditor** | `2`    | Ve todo (en proceso y cerradas), solo lectura, exporta backup sin datos personales |

---

## Tecnologías

- **PHP 8.1+** (probado en 8.1 y 8.2) — sin Composer, sin framework
- **MySQL 8.x** con PDO
- **Bootstrap 5 + Bootswatch Sandstone**
- **SweetAlert2**, **Chart.js**
- **Sodium** (`sodium_crypto_secretbox`) para contraseñas reversibles
- **FPDF** (bundle en `lib/`) para el PDF del ranking
- **cURL** para el envío de emails vía endpoint de WordPress
- **ZipArchive** para el backup

---

## Arquitectura

```
index.php (router único)
├── config/constants.php      → constantes de app (roles, formularios, estados, categorías)
├── services/db.php           → conexión PDO + credenciales por entorno
├── controllers/              → lógica funcional (no clases)
├── models/                   → clases PDO simples (Usuario, Formulario, Sostenibilidad, Integrado)
├── pages/                    → vistas (admin/, auth/, reports/, Home, Detalle, Formulario)
├── components/               → UI compartida + helpers (AppNavbar, AuthHelper, ProtectedRoutes)
├── partials/                 → pageStart.php / pageEnd.php (wrapper HTML)
├── helpers/functions.php     → SweetAlert, showMessage, mostrarEstado, shortText
├── cache/                    → caché de archivos de la API (auto-generado)
└── lib/fpdf/                 → biblioteca FPDF
```

El router (`index.php`) es un único punto de entrada: inicia sesión, carga constantes y BD, resuelve la ruta y decide qué vista incluir. Los controllers son funciones, no clases, y las vistas incluyen controllers/modelos vía `require_once`.

---

## Instalación local

### Requisitos

- PHP 8.1+ con extensiones: `pdo_mysql`, `sodium`, `curl`, `zip`
- MySQL 8.x

### Pasos

1. **Clonar el proyecto** dentro del docroot de tu servidor web (ej: `C:\wamp64\www\second-stage-php`).
2. **Crear la base de datos** y cargar las credenciales en `.env`:

   ```ini
   DB_HOST=localhost
   DB_NAME=second_stage_db
   DB_USER=root
   DB_PASS=
   DB_CHARSET=utf8mb4
   TABLE_PREFIX=wp_
   ```

3. **Crear la estructura de tablas** entrando (logueado como admin) a:
   `Panel de control → Restablecer sistema → Crear estructura base de datos`
   o directamente a la ruta `/crear-estructura`.

4. **Abrir** `http://localhost/second-stage-php/` y loguearse.

> El `TABLE_PREFIX` se usa solo para evitar colisiones si la BD es compartida con WordPress. El prefijo real de las tablas es `{TABLE_PREFIX}second_stage_` (ej: `wp_second_stage_usuarios`).

---

## Deploy en producción

### Configuración por entorno

El archivo `services/db.php` **detecta el entorno automáticamente**:

- **Dev (WAMP)**: lee credenciales de `.env`
- **Prod (hosting WordPress)**: lee credenciales y prefijo de `wp-config-hosting.php` (una carpeta arriba del docroot, fuera del árbol público)

No hay que configurar nada más: al subir los archivos, el sistema toma las credenciales del hosting solo.

### Pasos

1. Subir todo el proyecto a una **subcarpeta** del docroot (ej: `/sistema-evaluaciones/`).
2. Crear las 4 tablas (`usuarios`, `formulario`, `sostenibilidad`, `integrado`) ejecutando el SQL de `database/setup.php` o el panel de mantenimiento.
3. Importar usuarios (o darlos de alta desde el panel).
4. Asegurar que la carpeta `cache/` sea escribible.

### Sobre las URLs

Las URLs usan la constante `APP_URL` (= `BASE_URL . 'index.php/'`) para los links internos, y `BASE_URL` solo para assets (CSS/JS). Esto hace que la app funcione en cualquier subcarpeta, incluso en hostings que bloquean `.htaccess`/`mod_rewrite` (se usa `PATH_INFO` de PHP nativo: `index.php/login`).

---

## Estructura del proyecto

| Carpeta        | Contenido                                                                                                                                     |
| -------------- | --------------------------------------------------------------------------------------------------------------------------------------------- |
| `assets/`      | CSS y JS (formulario.js con validaciones y guardado parcial)                                                                                  |
| `cache/`       | Caché de archivos de la API (auto-generado, con `.htaccess` que bloquea acceso directo)                                                       |
| `components/`  | `AppNavbar`, `AuthHelper` (roles), `ProtectedRoutes` (auth), `LoadedPeople` (accordion usuarios)                                              |
| `config/`      | `constants.php` — todas las constantes de la app                                                                                              |
| `controllers/` | Lógica por página/flujo (Login, Home, Detalle, Formulario, Sostenibilidad, Integrado, Export, Ranking, RegistroJueces, Cache, ChangePassword) |
| `database/`    | `setup.php` (crear/truncar/dropear tablas)                                                                                                    |
| `helpers/`     | `functions.php` — helpers de UI y evaluación                                                                                                  |
| `lib/`         | FPDF                                                                                                                                          |
| `models/`      | Clases PDO: `Usuario`, `Formulario`, `Sostenibilidad`, `Integrado`                                                                            |
| `pages/`       | Vistas: `Home`, `Detalle`, `Formulario`, `auth/`, `admin/`, `reports/`                                                                        |
| `partials/`    | `pageStart.php` / `pageEnd.php` — wrapper HTML común                                                                                          |
| `services/`    | `db.php`, `CacheService.php`, `EmailService.php`, `PasswordCrypto.php`                                                                        |

---

## Base de datos

4 tablas con prefijo `{TABLE_PREFIX}second_stage_`:

| Tabla            | Contenido                                                                         |
| ---------------- | --------------------------------------------------------------------------------- |
| `usuarios`       | Jueces, auditores y admin (contraseña cifrada reversible + rol + categorías JSON) |
| `formulario`     | Evaluaciones de primera instancia (4 criterios + menciones)                       |
| `sostenibilidad` | Evaluaciones de reporte de sostenibilidad (21 criterios)                          |
| `integrado`      | Evaluaciones de reporte integrado (8 criterios)                                   |

Particularidades:

- **No hay tabla `scores`**: el ranking se calcula dinámicamente con `UNION ALL` + `AVG()` sobre las 3 tablas de evaluación.
- **No hay módulo de innovación**: se eliminó del proyecto (2026-07-17).
- Las contraseñas se guardan con `sodium_crypto_secretbox` (cifrado reversible, clave+nonce por usuario) para poder reenviarlas por email — es una decisión deliberada que replica al sistema original.

> El esquema completo (definición de columnas, índices) está en `database/setup.php`, que es la fuente de verdad.

---

## Pipeline de datos y caché

```
GET /wp-json/mo/v1/enrolled (WordPress)
        ↓
ApiController::getData()  → TTL 300s (5 min)
        ↓
Fingerprint MD5 del JSON  → ¿cambió desde el último check?
        ↓
sí: reprocesa y guarda en cache/   no: restaura de cache/
        ↓
$_SESSION: inscriptions, second_forms, integrated_reports, sustainability_reports
```

- El caché es **por archivo** (`cache/{type}.json`, con gzip para `second_forms`) + `meta.json` con el fingerprint.
- Se escribe con `flock(LOCK_EX)` para evitar escrituras concurrentes.
- Desde el panel se puede **borrar la caché** para forzar una recarga desde la API.
- `$_SESSION['second_forms']` está **vacío por diseño** (los formularios de segunda instancia se buscan en los archivos de caché al detallar cada inscripción).

---

## Rutas

El mapeo de rutas está en `index.php`. Las URLs públicas son `login` y `logout`; el resto requiere sesión.

| Ruta                         | Vista                                            |
| ---------------------------- | ------------------------------------------------ |
| `/` y `/home`                | Home (listado de inscripciones filtrado por rol) |
| `/detalle/{id}`              | Detalle de la propuesta                          |
| `/formulario/{id}`           | Evaluación de primera instancia                  |
| `/sostenibilidad/{id}`       | Evaluación de reporte de sostenibilidad          |
| `/integrado/{id}`            | Evaluación de reporte integrado                  |
| `/login`                     | Login                                            |
| `/logout`                    | Cierre de sesión                                 |
| `/cambiar-clave`             | Cambio de contraseña                             |
| `/panel`                     | Panel del admin                                  |
| `/ranking`                   | Ranking por categoría                            |
| `/registro-jueces-auditores` | Gestión de jueces y auditores                    |
| `/exportar-ranking`          | Descarga PDF del ranking (admin)                 |
| `/exportar-backup`           | Descarga ZIP backup (admin/auditor)              |

---

## Mantenimiento

Todas las acciones destructivas del panel (`/panel`) son **POST-only** y solo para admin:

- **Exportar datos (ZIP)**: backup CSV de las tablas de evaluación.
- **Borrar cache**: borra los archivos de caché de la API; la próxima consulta recarga desde el servidor.
- **Borrar base de datos**: `TRUNCATE` de las 3 tablas de evaluación (no toca `usuarios`).
- **Restablecer sistema**: `DROP` de las 3 tablas de evaluación (preserva `usuarios`) u opción de recrear toda la estructura (`CREATE TABLE IF NOT EXISTS`).
- **Exportar a PDF**: ranking con el ganador por categoría.

El envío de emails de credenciales usa un endpoint de WordPress (`/wp-json/sendemailapi/v1/enviar`); requiere que ese endpoint exista en el sitio WP.

---

## Estado

✅ En producción y funcionando (10/08/2026).
