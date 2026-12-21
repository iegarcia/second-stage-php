# Second Stage PHP

A web application currently in production for managing the evaluation process of the BritCham Argentina Sustainable Leadership Award.

It allows administrators, judges, and auditors to review submissions, complete evaluations, generate rankings, and export results.

This is the current version of an application originally built with React and Firebase. The migration preserved the core workflow and reimplemented it with PHP, MySQL, and a modular architecture.

## Project status

**In production and used in real evaluation cycles.**

Previous version: [Second Stage - React + Firebase](https://github.com/iegarcia/second-stage)

## Features

- Three evaluation types: initial initiative, sustainability report, and integrated report.
- Draft saving and final submission, with previously saved evaluations preloaded.
- Submission details, attachments, and evaluation status.
- Judge and auditor management with category assignments.
- Role-based permissions for administrators, judges, and auditors.
- Dynamic category rankings and PDF export.
- CSV and ZIP data exports.
- Caching of data retrieved from WordPress to reduce external requests.

## Roles

| Role | Responsibility |
| --- | --- |
| Administrator | Manage users, evaluations, rankings, and maintenance |
| Judge | Evaluate submissions in assigned categories |
| Auditor | Review evaluations without changing scores |

## Architecture

```text
index.php
├── config/       Constants, roles, and categories
├── controllers/  Authentication, evaluation, and administration workflows
├── models/       Data access through PDO
├── pages/        Views by role and feature
├── components/   Shared UI and access controls
├── helpers/      Evaluation and presentation helpers
├── services/     Database, cache, email, and security
├── database/     Table creation
├── assets/       CSS and JavaScript
├── partials/     Shared templates
└── lib/          FPDF and bundled resources
```

A central PHP router resolves routes and views; controllers manage workflows, and models encapsulate data access. Routing supports `PATH_INFO` and deployment in subdirectories, which is useful for shared hosting environments.

## Tech stack

- PHP 8.1+
- MySQL 8.x with PDO
- Bootstrap 5 and Bootswatch Sandstone
- JavaScript, Chart.js, and SweetAlert2
- FPDF, cURL, ZipArchive, and Sodium

## Technical highlights

- **Migration from Firebase:** Replaced authentication and persistence with PHP and MySQL.
- **Deployment compatibility:** No framework or Composer required; supports subdirectories and shared hosting.
- **Persistent evaluations:** Supports drafts and final submissions by proposal and evaluator.
- **Dynamic rankings:** Calculates averages from completed evaluations.
- **Integration caching:** Temporarily stores and refreshes data retrieved from WordPress.
- **Role-based authorization:** Provides different permissions in views and server-side operations.

## Run locally

Requirements:

- PHP 8.1 or later with `pdo_mysql`, `sodium`, `curl`, and `zip`.
- MySQL 8.x.
- A web server that supports PHP.

1. Create a MySQL database.
2. Copy `.env.example` to `.env` and complete the local configuration.
3. Configure test WordPress endpoints if you want to use the integration.
4. Place the project in your web server's document root.
5. Initialize the tables and create an administrator account.
6. Open the application through your local web server.

The `.env.example` file contains local example values. Configure test endpoints under your control; avoid connecting a local environment to the client's live services or data.

## Security

- Protected routes require authentication and permission checks.
- Database access is implemented with PDO.
- HTML output is escaped before rendering.
- Resolved routes are validated before views are loaded.
- The cache directory is protected against direct access.
- Environment credentials must be kept out of the repository and the public document root.

Do not commit `.env` files, backups, caches, or personal data. Before publishing or deploying changes, review the Git history and rotate any real credentials that may have been included.

## Scope

The platform is tailored to the award's evaluation process and depends on forms, categories, and WordPress integrations configured for that environment.
