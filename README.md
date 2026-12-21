# Second Stage PHP

Aplicación web desplegada en producción para gestionar el proceso de evaluación del Premio BritCham Argentina al Liderazgo Sostenible.

Permite a administradores, jueces y auditores consultar propuestas, completar evaluaciones, generar rankings y exportar resultados.

Este proyecto es la versión actual de una aplicación originalmente desarrollada con React y Firebase. La migración conservó el flujo funcional y lo reimplementó con PHP, MySQL y una arquitectura modular.

## Estado del proyecto

**En producción y utilizado en procesos reales de evaluación.**

Versión anterior: [Second Stage - React + Firebase](https://github.com/iegarcia/second-stage)

## Funcionalidades

- Tres tipos de evaluación: primera instancia, reporte de sostenibilidad y reporte integrado.
- Guardado parcial y envío final, con pre-carga de evaluaciones existentes.
- Vista de propuestas, adjuntos y estado de evaluación.
- Gestión de jueces y auditores con asignación por categoría.
- Permisos diferenciados para administradores, jueces y auditores.
- Ranking dinámico por categoría y exportación a PDF.
- Exportación de datos a CSV y ZIP.
- Caché de datos obtenidos desde WordPress para reducir llamadas externas.

## Roles

| Rol | Responsabilidad |
| --- | --- |
| Administrador | Gestionar usuarios, evaluaciones, rankings y mantenimiento |
| Juez | Evaluar propuestas de sus categorías asignadas |
| Auditor | Consultar evaluaciones sin modificar calificaciones |

## Arquitectura

```text
index.php
├── config/       Constantes, roles y categorías
├── controllers/  Flujos de autenticación, evaluación y administración
├── models/       Acceso a datos mediante PDO
├── pages/        Vistas por perfil y módulo
├── components/   Interfaz y controles de acceso compartidos
├── helpers/      Helpers de evaluación y presentación
├── services/     Base de datos, caché, correo y seguridad
├── database/     Creación de tablas
├── assets/       CSS y JavaScript
├── partials/     Plantillas HTML comunes
└── lib/          FPDF y recursos incluidos
```

Un router PHP central resuelve las rutas y las vistas; los controladores gestionan los flujos y los modelos encapsulan el acceso a datos. El routing admite `PATH_INFO` y ejecución en subcarpetas, útil para entornos de hosting compartido.

## Tecnologías

- PHP 8.1+
- MySQL 8.x con PDO
- Bootstrap 5 y Bootswatch Sandstone
- JavaScript, Chart.js y SweetAlert2
- FPDF, cURL, ZipArchive y Sodium

## Decisiones técnicas

- **Migración desde Firebase:** sustitución de autenticación y persistencia por PHP y MySQL.
- **Compatibilidad de despliegue:** aplicación sin framework ni Composer, preparada para subcarpetas y hosting compartido.
- **Evaluaciones persistentes:** soporte para borradores y envíos finales por propuesta y evaluador.
- **Ranking dinámico:** promedios calculados a partir de evaluaciones cerradas.
- **Caché de integración:** almacenamiento temporal y actualización de datos obtenidos desde WordPress.
- **Autorización por rol:** permisos diferenciados en las vistas y operaciones del servidor.

## Ejecución local

Requisitos:

- PHP 8.1 o superior con `pdo_mysql`, `sodium`, `curl` y `zip`.
- MySQL 8.x.
- Servidor web compatible con PHP.

1. Crear una base de datos MySQL.
2. Copiar `.env.example` a `.env` y completar la configuración local.
3. Configurar endpoints de prueba de WordPress si se desea utilizar la integración.
4. Colocar el proyecto dentro del docroot del servidor web.
5. Inicializar las tablas y crear un usuario administrador.
6. Abrir la aplicación desde el servidor local.

El archivo `.env.example` usa valores de ejemplo locales. Configura endpoints de prueba bajo tu control; evita conectar un entorno local con servicios o datos reales del cliente.

## Seguridad

- Las rutas protegidas requieren autenticación y validación de permisos.
- Las consultas de datos utilizan PDO.
- La salida HTML se escapa antes de mostrarse.
- La carga de vistas valida la ruta resuelta.
- El directorio de caché está protegido contra acceso directo.
- Las credenciales de cada entorno deben mantenerse fuera del repositorio y del docroot público.

No incluyas archivos `.env`, respaldos, cachés ni datos personales en commits. Antes de publicar o desplegar cambios, revisa el historial y rota cualquier credencial real que pudiera haberse incluido.

## Alcance

La plataforma está adaptada al proceso de evaluación del premio y depende de formularios, categorías e integraciones con WordPress definidos para ese entorno.
