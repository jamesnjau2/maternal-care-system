# 1. Project Overview

> **Documentation status:** Generated from codebase inspection on 22 July 2026.  
> **Implementation status:** Early scaffold — Laravel 12 + Breeze authentication only. Domain modules are **planned**, not yet implemented.

## Purpose

The **Maternal Care System** (working name: *ANC Tracker*) is a Laravel-based web application designed to digitize antenatal (ANC) and postnatal (PNC) care tracking for **Level 1 and Level 2 health facilities** in **Murang'a County, Kenya**.

The system aims to replace paper-based antenatal cards and fragmented facility records with a single, facility-scoped digital record that follows a mother from first ANC visit through delivery, postnatal checks, and family planning counselling.

## Problem Solved

| Challenge | How the system addresses it |
|-----------|----------------------------|
| Paper ANC cards are lost or incomplete | Centralized digital antenatal card with visit history |
| High-risk pregnancies missed between visits | Automated flagging, SMS alerts, and referral tracking |
| No facility-level visibility for managers | Dashboards and exportable reports |
| Patients forget appointments | SMS reminders via Africa's Talking (planned) |
| Weak audit trail for county oversight | Audit logs and role-based access (planned) |
| Data silos across dispensaries | Facility-scoped records with county admin view (planned) |

## Objectives

1. **Register and track** expectant and new mothers across Murang'a Level 1 & 2 facilities.
2. **Record ANC visits** (vitals, TT immunization, supplements, urinalysis, FHR).
3. **Record PNC visits** and newborn outcomes after delivery.
4. **Flag complications** and manage referrals to higher-level facilities (e.g. Murang'a Level 5 Hospital).
5. **Send SMS notifications** for appointments, high-risk alerts, and health education.
6. **Generate reports** for facility managers and county health office.
7. **Enforce role-based access** for clinicians, managers, administrators, and optionally patients.

## Intended Users

| User | Description |
|------|-------------|
| **Clinician** | Nurse or midwife who records visits, complications, deliveries, and referrals |
| **Facility Manager** | Facility in-charge who registers patients, monitors metrics, and runs reports |
| **System Administrator** | County IT / health office staff managing users, security, backups, and audit |
| **Patient** *(optional)* | Expectant or new mother viewing their antenatal card and reminders *(UI prototype only)* |

## High-Level Architecture

```mermaid
flowchart TB
    subgraph Client["Client Layer"]
        Browser["Web Browser<br/>(Blade + Alpine.js + Tailwind)"]
    end

    subgraph App["Application Layer (Laravel 12)"]
        Routes["Routes (web.php, auth.php)"]
        Controllers["Controllers"]
        Services["Services (planned)"]
        Jobs["Queue Jobs (planned)"]
        Policies["Policies (planned)"]
    end

    subgraph Data["Data Layer"]
        MySQL["MySQL / SQLite<br/>maternal_care DB"]
        Cache["Cache (database)"]
        Queue["Queue (database)"]
        Sessions["Sessions (database)"]
    end

    subgraph External["External Services (planned)"]
        AT["Africa's Talking SMS API"]
        Mail["SMTP / Mail"]
    end

    Browser --> Routes
    Routes --> Controllers
    Controllers --> Services
    Services --> MySQL
    Controllers --> MySQL
    Jobs --> AT
    Jobs --> MySQL
    Controllers --> Cache
```

### Current vs Planned

| Layer | Current State |
|-------|---------------|
| Authentication | ✅ Laravel Breeze (login, register, password reset, email verify) |
| Profile management | ✅ Basic name/email/password |
| Dashboard | ⚠️ Placeholder ("You're logged in!") |
| Patient / ANC / PNC modules | ❌ Not implemented |
| SMS (Africa's Talking) | ❌ Not implemented |
| Reports / PDF / Excel | ❌ Not implemented |
| Role-based authorization | ❌ Not implemented |
| API (`routes/api.php`) | ❌ Does not exist |

A separate **React UI prototype** exists at `C:\Users\lenovo\Downloads\anc-tracking-system.jsx` and defines the intended UX, roles, and mock data for Murang'a facilities (e.g. Kandara Dispensary).

## Technologies Used

### Backend

| Technology | Version | Purpose |
|------------|---------|---------|
| PHP | ^8.2 | Runtime |
| Laravel | ^12.0 | Web framework |
| Laravel Breeze | ^2.4 (dev) | Auth scaffolding |
| SQLite / MySQL | — | Database (SQLite default in `.env.example`) |

### Frontend

| Technology | Version | Purpose |
|------------|---------|---------|
| Blade | — | Server-side templates |
| Tailwind CSS | ^3.1 / ^4.0 | Styling |
| Alpine.js | ^3.4 | Lightweight interactivity |
| Vite | ^7.0 | Asset bundling |
| Axios | ^1.11 | HTTP client (configured, minimal use) |

### Planned Integrations

| Package / Service | Purpose |
|-------------------|---------|
| Africa's Talking PHP SDK | SMS gateway |
| Laravel Excel / DomPDF | Report exports |
| Spatie Laravel Permission *(recommended)* | RBAC |

### Development Tools

- PHPUnit ^11.5 — Testing
- Laravel Pint — Code formatting
- Laravel Pail — Log tailing
- Laravel Sail — Docker dev environment

## Features

### Implemented (Current Codebase)

- User registration and login
- Password reset via email token
- Email verification flow (UI present; `MustVerifyEmail` commented out on `User` model)
- Profile update (name, email) and account deletion
- Session-based authentication with rate-limited login (5 attempts)
- Health check endpoint: `GET /up`
- Database-backed sessions, cache, and queue tables (infrastructure ready)

### Planned (From Requirements & UI Prototype)

- **Patient Registration** — Demographics, LMP, gravida/parity, facility assignment, ANC number generation
- **ANC Visit Recording** — Weight, BP, FHR, urinalysis, TT, supplements
- **PNC Visit Recording** — Postnatal checks, newborn data, family planning
- **Complication Tracking** — Severity, stage (antenatal/postnatal), notes
- **Referral Management** — Reason, destination facility, outcome
- **Appointment Scheduling** — Next visit date with reminder SMS
- **High-Risk Flagging** — Automatic alerts for missed visits and complications
- **SMS Notifications** — Appointment reminders, emergency alerts, bulk education
- **Facility Dashboard** — Active ANC/PNC counts, high-risk patients, upcoming appointments
- **Reports** — Facility and county-level exports (PDF/Excel)
- **User Management** — Role assignment per facility
- **Audit Trail** — Immutable action log
- **Security Policy** — 2FA for admins *(prototype UI only)*

## Related Documentation

- [System Architecture](./02-system-architecture.md)
- [Module Documentation](./05-module-documentation.md)
- [Developer Guide](./14-developer-guide.md)
- [Deployment Guide](./13-deployment-guide.md)

## Architectural Notes & Recommendations

1. **Gap between prototype and backend:** The React prototype defines rich domain models; the Laravel app has not yet created corresponding migrations, models, or controllers. Prioritize schema design before UI porting.
2. **Open registration:** Breeze allows self-registration — disable or restrict in production; only admins should create staff accounts.
3. **Email verification disabled:** `User` model has `MustVerifyEmail` commented out while `/dashboard` requires `verified` middleware — verify this behavior matches deployment intent.
4. **No facility scoping:** Multi-tenancy by facility must be designed early (global scopes or middleware) to prevent cross-facility data leaks.
