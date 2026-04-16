# MM Archive System

**Internal Document Request and Archive Management System**
Office of the University Registrar — Centro Escolar University

---

## Overview

MM Archive is a strictly internal web-based system used exclusively by staff of the Office of the University Registrar at CEU. It manages the end-to-end workflow for requesting, pulling, scanning, and filing physical student records stored in the Registrar's archive.

> **Access is restricted to authorized Registrar Office personnel only.**
> Students and alumni cannot access this system.

---

## Workflow

```
SRA submits request  →  Records Dept pulls document  →  Document handed to SRA  →  Scanned & filed back
     [PENDING]                   [PULLED]                                              [SCANNED]
```

1. **Student Records Assistant (SRA)** submits a document request via the Staff Dashboard
2. **Records Department personnel** receives the request, locates the physical record, and marks it as **Pulled**
3. The document is handed over to the requesting SRA
4. The document is scanned, filed back into the archive, and marked as **Scanned**

---

## Roles

| Role | Access | Credentials |
|---|---|---|
| **Admin** | Records Department — full dashboard, user management, stats, CSV export | `credentials = 1` |
| **Staff** | Student Records Assistant — submit and track requests | `credentials = 2` |

---

## Tech Stack

- **Backend:** PHP 7.4, PDO, class-based MVC-like architecture
- **Database:** MySQL 5.7 (InnoDB, utf8mb4)
- **Frontend:** Bootstrap 5.3, jQuery 3.6, DataTables 1.13.4, Font Awesome 6.4, Inter font
- **Server:** Apache via WAMP (Windows development)

---

## Security Features

- Session-based authentication with bcrypt password hashing
- Legacy MD5 passwords auto-migrate to bcrypt on first login
- CSRF protection on all state-changing operations (POST-only)
- Session timeout after 30 minutes of inactivity
- Soft delete with full audit trail (`tbl_logs`)
- XSS prevention via `htmlspecialchars` on all output
- Account status control (activate / deactivate)
- Rate limiting on login attempts (5 attempts / 5 minutes)

---

## Document Types Handled

- Transcript of Records (TOR)
- Diploma
- Certificate of Graduation / Enrollment
- Other physical records in the Registrar's archive

---

## Database Setup

Import `arch.sql` into your MySQL server, then configure your connection in:

```
resource/php/class/config.php
```

Default local credentials (override via environment variables):

```php
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=arch
```

---

## Project Structure

```
arch/
├── index.php                  # Landing page (internal system overview)
├── login.php                  # Login page
├── login_process.php          # Authentication handler
├── dashboard.php              # Staff (SRA) dashboard
├── bdashboard.php             # Admin (Records Dept) dashboard
├── users.php                  # User management (Admin only)
├── user_process.php           # User management API endpoint
├── request_docu_process.php   # Document request submission handler
├── pulled_process.php         # Mark request as Pulled
├── filed_process.php          # Mark request as Filed
├── scanned_process.php        # Mark request as Scanned
├── delete_process.php         # Soft delete a request
├── export_csv.php             # CSV export (Admin only)
├── get_stats.php              # Statistics JSON endpoint (Admin only)
├── get_request_detail.php     # Request detail JSON endpoint (Admin only)
├── logout.php                 # Session destroy + redirect
└── resource/
    ├── css/                   # Page-specific stylesheets
    ├── js/                    # login.js
    ├── img/                   # CEU logo
    └── php/
        ├── ajax/              # AJAX partial loaders for DataTables
        ├── class/             # Classes: config, login, request_documents, etc.
        └── core/              # init.php (session timeout, autoloader)
```

---

*MM Archive System — Centro Escolar University, Office of the University Registrar*
