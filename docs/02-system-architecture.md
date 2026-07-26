# 2. System Architecture

## Overall Architecture

The Maternal Care System follows a **monolithic Laravel MVC architecture** with server-rendered Blade views. Background work (SMS, reports) is intended to run via Laravel's queue system. There is no separate API layer or SPA frontend in the current codebase.

```mermaid
C4Context
    title System Context — Maternal Care System

    Person(clinician, "Clinician", "Records ANC/PNC visits")
    Person(manager, "Facility Manager", "Registers patients, views reports")
    Person(admin, "System Admin", "Manages users and county oversight")

    System(mcs, "Maternal Care System", "Laravel web application")
    System_Ext(at, "Africa's Talking", "SMS gateway (planned)")
    System_Ext(db, "MySQL Database", "Persistent storage")

    Rel(clinician, mcs, "Uses via browser")
    Rel(manager, mcs, "Uses via browser")
    Rel(admin, mcs, "Uses via browser")
    Rel(mcs, db, "Reads/writes")
    Rel(mcs, at, "Sends SMS (planned)")
```

## Laravel Architecture

```mermaid
flowchart LR
    subgraph HTTP
        Request["HTTP Request"]
        Middleware["Global + Route Middleware"]
        Router["Router"]
        Controller["Controller"]
        Response["HTTP Response"]
    end

    subgraph Domain
        FormRequest["Form Request"]
        Model["Eloquent Model"]
        Service["Service Class"]
        Policy["Policy"]
    end

    subgraph Infrastructure
        DB["Database"]
        Queue["Queue Worker"]
        Cache["Cache Store"]
        Mail["Mailer"]
        SMS["SMS Client"]
    end

    Request --> Middleware --> Router --> Controller
    Controller --> FormRequest
    Controller --> Policy
    Controller --> Service
    Service --> Model
    Model --> DB
    Controller --> Response
    Service --> Queue
    Queue --> SMS
```

### Laravel 12 Configuration

Routing and middleware are configured in `bootstrap/app.php` (no `app/Http/Kernel.php`):

```php
Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
```

**Registered route files:** `web.php`, `auth.php`, `console.php`  
**Not registered:** `api.php` (file does not exist)

## MVC Structure

| Layer | Location | Current Contents |
|-------|----------|------------------|
| **Model** | `app/Models/` | `User.php` only |
| **View** | `resources/views/` | Breeze auth, profile, dashboard, welcome |
| **Controller** | `app/Http/Controllers/` | Auth controllers + `ProfileController` |
| **Request** | `app/Http/Requests/` | `LoginRequest`, `ProfileUpdateRequest` |

### Planned MVC Additions

```
app/
├── Http/Controllers/
│   ├── PatientController.php
│   ├── AncVisitController.php
│   ├── PncVisitController.php
│   ├── ComplicationController.php
│   ├── ReferralController.php
│   ├── AppointmentController.php
│   ├── ReportController.php
│   ├── SmsController.php
│   ├── DashboardController.php
│   ├── UserManagementController.php
│   └── AuditLogController.php
├── Models/
│   ├── Patient.php, Facility.php, AncVisit.php, ...
├── Services/
│   ├── SmsService.php, ReportService.php, ...
├── Policies/
│   └── PatientPolicy.php, ...
└── Jobs/
    └── SendAppointmentReminder.php, ...
```

## Request Lifecycle

```mermaid
sequenceDiagram
    participant B as Browser
    participant W as Web Server
    participant L as Laravel
    participant M as Middleware
    participant C as Controller
    participant V as View/JSON

    B->>W: HTTP Request
    W->>L: Forward to public/index.php
    L->>L: Bootstrap Application
    L->>M: Run middleware stack
    alt Not authenticated (protected route)
        M-->>B: Redirect to /login
    else Authenticated
        M->>C: Dispatch to controller action
        C->>C: Validate (Form Request)
        C->>C: Authorize (Policy - planned)
        C->>C: Business logic
        C->>V: Return view or redirect
        V-->>B: HTML Response
    end
```

### Middleware in Use

| Middleware | Applied To | Purpose |
|------------|------------|---------|
| `guest` | Auth routes (login, register) | Redirect authenticated users |
| `auth` | Dashboard, profile, logout | Require login |
| `verified` | `/dashboard` | Require verified email |
| `signed` | Email verification link | Prevent tampering |
| `throttle:6,1` | Verification resend | Rate limit |

## Data Flow

### Current: User Authentication

```mermaid
flowchart TD
    A["POST /login"] --> B["LoginRequest validates email/password"]
    B --> C["Rate limiter check (5 attempts)"]
    C --> D["Auth::attempt()"]
    D --> E["Session stored in sessions table"]
    E --> F["Redirect to /dashboard"]
```

### Planned: ANC Visit Recording

```mermaid
flowchart TD
    A["Clinician opens patient"] --> B["PatientController@show"]
    B --> C["Authorize via PatientPolicy"]
    C --> D["POST /patients/{id}/anc-visits"]
    D --> E["StoreAncVisitRequest validates"]
    E --> F["AncVisitService creates visit"]
    F --> G["Update patient high_risk flag if needed"]
    G --> H["Dispatch SendAppointmentReminder job"]
    H --> I["AuditLog records action"]
    I --> J["Redirect with success flash"]
```

## Authentication Flow

```mermaid
stateDiagram-v2
    [*] --> Guest
    Guest --> Login: Visit /login
    Login --> Authenticated: Valid credentials
    Login --> Guest: Invalid credentials (rate limited)
    Guest --> Register: Visit /register
    Register --> Authenticated: Account created
    Authenticated --> Unverified: Email changed
    Unverified --> Verified: Click verification link
    Authenticated --> Guest: Logout
    Guest --> ResetPassword: Forgot password
    ResetPassword --> Guest: Password updated
```

**Session driver:** Database (`SESSION_DRIVER=database`)  
**Password hashing:** Bcrypt (`BCRYPT_ROUNDS=12`)  
**Guard:** `web` (session-based)

## SMS Flow (Planned)

```mermaid
sequenceDiagram
    participant S as Scheduler/Cron
    participant J as SendReminderJob
    participant DB as Database
    participant AT as Africa's Talking
    participant P as Patient Phone

    S->>J: Daily at 07:00 EAT
    J->>DB: Query appointments in 24h
    loop Each appointment
        J->>AT: POST /messaging
        AT->>P: SMS delivered
        AT-->>J: Message ID / status
        J->>DB: Log to sms_logs
    end
    alt Delivery failure
        J->>J: Retry (max 3, exponential backoff)
        J->>DB: Mark failed in sms_logs
    end
```

**SMS types (from UI prototype):**

- Appointment reminder (24h before)
- High-risk missed visit alert (to clinician)
- Emergency alert
- Postnatal reminder (6-week check)
- Bulk health education

## Reporting Flow (Planned)

```mermaid
flowchart LR
    A["Manager selects report + filters"] --> B["ReportController"]
    B --> C["ReportService queries DB"]
    C --> D{Export format?}
    D -->|PDF| E["DomPDF render"]
    D -->|Excel| F["Laravel Excel export"]
    D -->|Screen| G["Blade chart view"]
    E --> H["Download response"]
    F --> H
    G --> I["Dashboard view"]
```

**Planned report types:**

- Active ANC caseload by facility
- High-risk patient list
- Missed appointments
- Complication summary
- Referral outcomes
- SMS delivery statistics

## Component Inventory

| Component | Status | File(s) |
|-----------|--------|---------|
| Service Provider | ✅ Empty scaffold | `app/Providers/AppServiceProvider.php` |
| Custom Middleware | ❌ None | — |
| Policies | ❌ None | — |
| Events / Listeners | ❌ None | Uses framework events only |
| Jobs | ❌ None | Queue tables exist |
| Notifications | ❌ None | Uses `ResetPassword` notification |
| Scheduled Tasks | ❌ None | `routes/console.php` has `inspire` only |

## Cross-References

- [Authentication Documentation](./10-authentication.md)
- [SMS Module](./11-sms-module.md)
- [Reporting Module](./12-reporting-module.md)
- [Database Documentation](./04-database-documentation.md)
