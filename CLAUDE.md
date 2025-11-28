# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

The Sci-Bono Training Management System (TMS) is a web-based learning management platform designed to host, manage, and deliver training programs for both internal trainer development (Train-the-Trainer programs) and external organizational clients seeking ICT and 4IR skills training services.

**Current Status**: Planning phase - Full PRD and design system available in Documentation/

## Technology Stack

### Backend
- **Language**: PHP 8.0+
- **Database**: MySQL 8.0 / MariaDB 10.5+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PDF Generation**: TCPDF/Dompdf
- **Email**: PHPMailer 6.x
- **Excel Export**: PhpSpreadsheet

### Frontend
- **HTML5/CSS3** with custom design system
- **JavaScript**: Vanilla JS (ES6+)
- **Animations**: GSAP 3.x
- **Charts**: Chart.js 4.x
- **File Upload**: Dropzone.js 5.x
- **Rich Editor**: Quill.js 1.3.x
- **Drag & Drop**: SortableJS 1.15.x

## Architecture

This is a **custom MVC framework** (not Laravel/Symfony). The architecture follows a layered approach:

1. **Router** (index.php) → Routes defined in `src/Config/routes.php`
2. **Controllers** → Handle HTTP requests
3. **Service Layer** → Business logic (UserService, CourseService, etc.)
4. **Repository Pattern** → Data access via PDO
5. **Models** → Data entities
6. **Views** → PHP templates with layouts/components

### Key Architectural Patterns
- **Repository Pattern**: All database queries go through repositories (e.g., UserRepository, CourseRepository)
- **Service Layer**: Business logic is in services, not controllers
- **Middleware**: AuthMiddleware, RoleMiddleware, CsrfMiddleware, RateLimitMiddleware
- **Front Controller**: All requests route through `public/index.php`

## Directory Structure

```
/var/www/sci-bono-tms/
├── public/              # Web root (document root)
│   ├── index.php        # Front controller
│   ├── .htaccess        # URL rewriting rules
│   └── assets/          # CSS, JS, images, fonts
├── src/                 # Application source code
│   ├── Config/          # Configuration files
│   ├── Core/            # Framework core (Router, Database, Auth, etc.)
│   ├── Controllers/     # Request handlers
│   ├── Models/          # Data entities
│   ├── Services/        # Business logic layer
│   ├── Repositories/    # Data access layer (PDO)
│   ├── Middleware/      # Request/response middleware
│   ├── Helpers/         # Utility functions
│   └── Views/           # PHP templates
├── storage/             # User uploads, certificates, cache, logs
├── database/            # Migrations, seeds, schema.sql
└── Documentation/       # PRD and design system
```

## Database Design

The system uses MySQL/MariaDB with the following core entities:

### User Management
- **organizations**: Client organizations and schools
- **users**: System users (learners, trainers, admins)
- **roles**: RBAC roles (Super Admin, Admin, Organization Manager, Trainer, Learner)
- **user_roles**: Many-to-many relationship for users and roles
- **permissions**: Granular permissions

### Course Structure
- **courses**: Training programs
- **modules**: Course sections
- **lessons**: Individual learning units within modules
- **content**: Lesson content (text, video, files)
- **resources**: Downloadable materials

### Assessment System
- **assessments**: Quizzes and exams
- **questions**: Assessment questions with types (multiple choice, true/false, essay, file upload)
- **submissions**: Student assessment attempts
- **answers**: Individual question responses

### Progress Tracking
- **enrollments**: User course registrations
- **progress**: Lesson completion tracking
- **sessions**: Scheduled training sessions (face-to-face or remote)
- **attendance**: Session attendance records

### Certification
- **certificates**: Generated course completion certificates
- **certificate_templates**: Customizable certificate designs

## API Design

### Endpoint Structure
Base URL: `/api/v1`

**Standard Response Format:**
```json
{
  "success": true,
  "data": { /* response data */ },
  "meta": { "total": 100, "page": 1, "per_page": 20 }
}
```

**Error Response:**
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid.",
    "details": { "email": ["The email field is required."] }
  }
}
```

### Main API Endpoints
- Authentication: `/api/v1/auth/*`
- Users: `/api/v1/users/*`
- Courses: `/api/v1/courses/*`
- Enrollments: `/api/v1/enrollments/*`
- Progress: `/api/v1/progress/*`
- Assessments: `/api/v1/assessments/*`

## Routing

URL routing uses Apache/Nginx rewrite to `index.php`:

**.htaccess:**
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

Routes are defined in `src/Config/routes.php` with HTTP method grouping:
- Public routes: `'GET' => [...]`, `'POST' => [...]`
- Authenticated routes: `'auth' => ['GET' => [...], 'POST' => [...]]`
- Admin routes: `'admin' => [...]`

## Security Requirements

- **Authentication**: Session-based (native PHP sessions)
- **Password Hashing**: PHP `password_hash()` with bcrypt
- **CSRF Protection**: Token validation via CsrfMiddleware
- **SQL Injection Prevention**: PDO prepared statements only
- **XSS Prevention**: HTML escaping on output
- **File Upload Validation**: Type/size checking via FileService
- **Rate Limiting**: Via RateLimitMiddleware
- **HTTPS**: Forced via .htaccess redirect

## Key Design System Elements

Located in `Documentation/design-system.html`:

### Color Palette
- **Primary**: `--sb-primary` (Deep Blue #1a2332)
- **Secondary**: `--sb-secondary` (Electric Cyan #00b5e2)
- **Accent**: `--sb-accent` (Vibrant Orange #ff6b35)
- **Dark**: `--sb-dark` (#0d0d0d)
- **Light**: `--sb-light` (#f8f9fa)

### Typography
- **Display Font**: Orbitron (headings, brand)
- **Body Font**: Inter (content, UI)

### Components
- Navigation system with responsive sidebar
- Card-based layouts
- Form components with validation states
- Button variants (primary, secondary, outline, ghost)
- Modal dialogs
- Toast notifications
- Progress indicators

## User Roles & Permissions

1. **Super Admin**: Full system access
2. **Admin**: Sci-Bono staff, manage all organizations
3. **Organization Manager**: Manage own organization's users and enrollments
4. **Trainer**: Deliver courses, grade assessments, manage sessions
5. **Learner**: Access courses, complete assessments

## Integration Points

### External Systems
- **Email**: SMTP via PHPMailer (SendGrid/Mailgun recommended)
- **File Storage**: Local filesystem with planned cloud storage (AWS S3/Cloudinary)
- **Video Conferencing**: External links to Zoom/Teams (no native integration)

### Planned Integrations
- Cisco Networking Academy API
- Certificate verification system (public endpoint)
- Excel reporting via PhpSpreadsheet

## Performance Requirements

- **Page Load Time**: < 3 seconds (target < 2s)
- **API Response Time**: < 500ms for standard operations
- **Database Queries**: Optimize for < 100ms per query
- **Concurrent Users**: Support 500 simultaneous users
- **File Upload**: Support up to 100MB per file

## Localization

- **Date Format**: DD/MM/YYYY (South African standard)
- **Time Format**: 24-hour clock
- **Timezone**: Africa/Johannesburg (SAST)
- **Currency**: ZAR (for future payment features)

## Development Notes

### Database Access Pattern
Always use the Repository pattern - never write raw SQL in controllers or services:
```php
// UserService.php
$user = $this->userRepository->findById($id);
$users = $this->userRepository->findByOrganization($orgId);
```

### Authentication Flow
```
1. User submits credentials → AuthController
2. AuthController → AuthService::login()
3. AuthService validates → UserRepository
4. On success: Session::set('user_id', $userId)
5. Redirect to role-based dashboard
```

### Middleware Chain
Request → Router → Middleware Stack → Controller → Service → Repository → Database

### File Upload Handling
Use `FileService` for all uploads:
- Validates file type and size
- Generates unique filenames
- Stores in `storage/uploads/`
- Symlinked to `public/uploads/` for serving

### Certificate Generation
Use `CertificateService`:
- Loads template from `certificate_templates` table
- Replaces placeholders (name, course, date)
- Generates PDF via TCPDF/Dompdf
- Stores in `storage/certificates/`
- Creates database record with verification code

## Common Queries

The PRD includes comprehensive documentation:
- Full database schema with all tables and relationships
- Detailed API endpoint specifications
- UI/UX component specifications
- Security implementation guidelines
- Deployment and infrastructure requirements

Refer to `Documentation/PRD_Sci-Bono_TrainingSystem.md` (4671 lines) for complete specifications.
