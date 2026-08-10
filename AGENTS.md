# Second Stage PHP - Agent Guide

## Project Overview
PHP web application for "Premios Sostenibilidad BritCham Argentina" judging process. Migrated from React 18 + Firebase to PHP + MySQL.

## Architecture
```
index.php (router: session_start → constants → DB → routing → pageStart/pageEnd)
├── config/constants.php      # BASE_URL, BASE_PATH, role/form/state constants
├── controllers/              # Function-based (not classes)
├── models/                   # Simple PDO classes (Formulario, Sostenibilidad, Integrado, Usuario)
├── pages/                    # Views (admin/, auth/, reports/)
├── components/               # Shared UI + helpers (AppNavbar, AuthHelper, ProtectedRoutes)
├── partials/                 # pageStart.php / pageEnd.php (Bootswatch Sandstone wrapper)
├── services/                 # db.php, CacheService.php, EmailService.php, PasswordCrypto.php
├── cache/                    # File cache (auto-generated, 4 .json + meta.json + gzip)
└── helpers/functions.php     # SweetAlert, showMessage, mostrarEstado, procesarEvaluacion
```

**Key: Vanilla PHP 8.1+. No Composer. No framework.**

## Critical Files
- `.opencode/memory/session-log.md` — Session history (most current)
- `config/constants.php` — All app-wide constants (read first)

## Entrypoints
| URL | File |
|-----|------|
| `/` | `pages/Home.php` |
| `/detalle/{id}` | `pages/Detalle.php` |
| `/formulario/{id}` | `pages/Formulario.php` |
| `/sostenibilidad/{id}` | `pages/reports/ReporteSostenibilidad.php` |
| `/integrado/{id}` | `pages/reports/ReporteIntegrado.php` |
| `/login` | `pages/auth/Login.php` |
| `/logout` | `pages/auth/Logout.php` |
| `/cambiar-clave` | `pages/auth/ChangePassword.php` |
| `/panel` | `pages/admin/Panel.php` |
| `/ranking` | `pages/admin/RankingCategorias.php` |
| `/registro-jueces-auditores` | `pages/admin/RegistroJuecesAuditores.php` |
| `/crear-estructura` | `database/setup.php` (CREATE TABLE IF NOT EXISTS, admin) |
| `/limpiar-base-datos` (POST) | `controllers/ExportController.php` — TRUNCATE eval tables |
| `/drop-tablas` (POST) | `database/setup.php` — DROP eval tables |
| `/exportar-ranking` | `controllers/ExportController.php` — PDF winner por categoría |
| `/exportar-backup` | `controllers/ExportController.php` — ZIP de las 4 tablas en CSV |
| `/limpiar-cache` (POST) | `controllers/CacheController.php` — borra cache de la API |

**Router:** `index.php` — mapa `$routes` (línea 110) resuelve `page/ID` a archivos bajo `pages/`. Soporta `?page=`, `PATH_INFO` (`/index.php/login`) y URL limpia. `realpath()` guard contra LFI.

## Database
**4 tables** with `second_stage_` suffix (prefijo dinámico vía `db_table_prefix()`):
- `usuarios` — Judges/auditors with sodium-reversible passwords
- `formulario` — First instance (4 criteria + 2 mentions: diversidad, clima — IA removida 31/07)
- `sostenibilidad` — 21 criteria (max 48 pts)
- `integrado` — 8 criteria (max 24 pts)

Prefijo:
- **Local (WAMP)**: `wp_` (vía `.env` → `TABLE_PREFIX=wp_`)
- **Prod (GoDaddy/Pagely)**: `wp_cec4712f69_` (vía `wp-config-hosting.php`)

Nombre real de tabla: `{prefix}second_stage_{name}`. Ej: `wp_second_stage_usuarios` en dev, `wp_cec4712f69_second_stage_usuarios` en prod.

No `scores` table. No `innovacion` (stub only).

**Esquema:** `database/setup.php` es la única fuente de verdad (no hay archivo de esquema separado).

## Auth & Roles
- Login: `Usuario::validarLogin()` — sodium decrypt + `hash_equals()`
- Passwords: **sodium_crypto_secretbox** (reversible, per-user key+nonce), NOT bcrypt
- `primer_login=1` → force password change on first login
- `$_SESSION['user']` = `{name, email, role, categories, primer_login}`
- Roles: `ROLE_ADMIN=0`, `ROLE_JUEZ=1`, `ROLE_AUDITOR=2`
- `AuthHelper.php`: `isAdmin()`, `puedeEditar()` (=admin or juez), `isAuditor()`
- `ProtectedRoutes.php`: `requireAuth()` — all pages except `login`/`logout`
- Logout: `session_destroy()` + redirect with 3s banner

## Cache / API Pipeline
- `ApiController.php:getData()` fetches `https://premiosostenibilidad.com.ar/wp-json/mo/v1/enrolled`
- TTL: 300s via `shouldCheckData()`
- Cache busting: MD5 fingerprint of raw JSON compared with `cache/meta.json`
- **4 session keys** populated: `inscriptions`, `second_forms`, `integrated_reports`, `sustainability_reports`
- File cache: `cache/{type}.json` (second_forms gzipped as `.json.gz`), writes with `flock(LOCK_EX)`
- `$_SESSION['second_forms']` is **empty by design** (normal)

## Evaluation Flow (ALL 3 FORMS)
1. URL `/sostenibilidad/{entry_id}` → controller finds attendee in session data
2. Identifies record by `persona_empresa_organizacion` + `nombre_anio_reporte` + `juez`
3. `obtenerPorNombreYJuez()` / `obtenerPorClave()` — SELECT from DB
4. **Auditor (`isAuditor()`):** `$juez = ''` → models omiten filtro por juez y devuelven la fila más reciente con `ORDER BY cerrado DESC, modificado_el DESC LIMIT 1`. Juez/admin conservan el filtro por nombre.
5. Pre-fills form with saved data; if `cerrado=1`, disables all inputs
6. POST: `procesarEvaluacion(modelo, $formData)` → model->guardar()
7. `guardar()`: checks if record exists → UPDATE else INSERT
8. `parcial=1` = draft (`cerrado=0`), `parcial=0` = final (`cerrado=1`)

## Commands (browser)
```
# Create tables (idempotent)
/second-stage-php/crear-estructura

# Destructive admin actions (POST only):
# /second-stage-php/limpiar-base-datos  → TRUNCATE eval tables
# /second-stage-php/drop-tablas         → DROP eval tables

# Downloads:
# /second-stage-php/exportar-ranking    → FPDF (winner per category)
# /second-stage-php/exportar-backup     → ZIP of all 4 tables as CSV
```

## Development Rules
1. **Includes:** Always `__DIR__` — never relative paths
2. **URLs:** `APP_URL` for internal navigation links (point to `index.php/...`); `BASE_URL` for assets/routes
3. **Session:** Check `isset()` before accessing `$_SESSION`
4. **Output:** `htmlspecialchars()` on all output; LFI via `realpath()` guard in router
5. **MySQL:** 8.x, no `CREATE INDEX IF NOT EXISTS` (verify via INFORMATION_SCHEMA if needed)
6. **Global `$pdo`:** Declared in `services/db.php`, accessed via `global $pdo`
7. **TRUNCATE:** Implicit commit in MySQL — cannot be wrapped in transactions
8. **Sodium extension required** for auth/PasswordCrypto.php
9. **SSL verify disabled** in `EmailService.php` (WAMP workaround, no `cacert.pem`)
10. **Cache dir** must be writable; `.htaccess` denies direct access

## Current Status (2026-08-10)
✅ Deployed to prod (`premiosostenibilidad.com.ar/sistema-evaluaciones/`), fully tested 10/08
✅ All 3 evaluation forms saving (partial/final)
✅ Auth with login, roles, password change, logout
✅ Load previous values on all forms
✅ Auditor reads latest saved data across judges (juez='' fix)
✅ Admin panel: CRUD jueces, ranking PieChart + PDF, CSV/ZIP backup
✅ Cache with TTL + fingerprint busting
❌ Innovación module (deprecated, not needed)

