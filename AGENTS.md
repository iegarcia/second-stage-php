# Second Stage PHP - Agent Guide

## Project Overview
PHP web application for "Premios Sostenibilidad BritCham Argentina" judging process. Migrating from React 18 + Firebase to PHP + MySQL.

## Critical Files (Read First)
- `PROGRESO.md` - **Main progress tracking (BRONZE SOURCE OF TRUTH)**
- `.opencode/memory/session-log.md` - Session history
- `.opencode/memory/decisions.md` - Architectural decisions
- `.opencode/memory/pending.md` - Current blockers

## Tech Stack
- **PHP:** 5.7.22 (vanilla, no framework)
- **MySQL:** 5.7.22 (via PDO)
- **Server:** WAMP (`/second-stage-php/`)
- **Frontend:** Bootstrap 5.3, SweetAlert2

## Architecture
```
index.php (router, BASE_URL/BASE_PATH defined here)
├── controllers/      # Function-based, not classes
├── models/           # Simple PHP classes
├── pages/            # Views (admin/, auth/, reportes/)
├── components/       # Shared UI
├── partials/         # Layout wrappers (pageStart.php, pageEnd.php)
└── services/         # DB connection
```

## Database Structure
**Tables:** `wp_second_stage_*` prefix (shared WordPress DB)
- `usuarios` - Judges + categories (JSON)
- `formulario` - First instance (4 criteria + 2 mentions)
- `sostenibilidad` - 21 specific criteria
- `integrado` - 8 specific criteria
- `innovacion` - 1 criterion (1-10 points)
- `scores` - Centralized rankings

## Session Keys
```php
$_SESSION['attendees']          // Raw API data
$_SESSION['inscriptions']       // Formatted list
$_SESSION['second_forms']       // Empty by design (normal)
$_SESSION['integrated_reports'] // Integrated reports
$_SESSION['sustainability_reports']
$_SESSION['user']               // HARDCODED - needs auth
```

## Commands
```bash
# Setup (run once)
database/setup.php

# Cleanup (drop tables)
database/cleanup.php

# Diagnose
/diagnostico.php
```

## Development Rules
1. **Paths:** Use `__DIR__` for includes (no relative paths)
2. **URLs:** Always use `BASE_URL` constant
3. **Session:** Check `isset()` before accessing `$_SESSION` keys
4. **Validation:** Use `isset()` and `empty()`, never trust input
5. **MySQL 5.7:** No `CREATE INDEX IF NOT EXISTS` - use INFORMATION_SCHEMA check
6. **Output:** `htmlspecialchars()` on all output (LFI protection via `realpath()`)

## Current Status (2026-04-30)
✅ First instance form saving (partial/final)
✅ Database structure complete
✅ Session caching working
❌ Authentication (hardcoded user)
❌ Load previous values
❌ Other controllers (Sostenibilidad, Integrado, Innovación)

## Gotchas
- `.env` file for DB credentials (localhost:3307) - **not committed**
- `pageStart.php` included AFTER constants defined in `index.php`
- Controllers auto-initialize session: `if (empty($_SESSION['attendees'])) getData();`
- `parcial=1` → draft, `parcial=0` → final (cerrado=1)
