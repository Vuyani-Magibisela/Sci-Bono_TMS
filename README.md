# Sci-Bono Training Management System (TMS)

A comprehensive learning management platform designed to host, manage, and deliver training programs for both internal trainer development (Train-the-Trainer programs) and external organizational clients seeking ICT and 4IR skills training services.

## Current Status: Foundation Phase Complete ✅

Sprint 1 (Days 1-8) has been successfully implemented. The system now has:
- Complete directory structure (38+ directories)
- Composer dependencies (PHPMailer, TCPDF, PhpSpreadsheet, Dotenv)
- Configuration system (.env, config files)
- Database schema (8 core tables)
- Seed data (6 roles, 19 permissions, super admin user)
- Core framework (Application, Router, Request, Response, Database, Session)
- Front controller with URL rewriting
- Sample controllers and views
- Design system and assets

**Next Phase**: Authentication system (login, registration, password reset, middleware)

---

## Technology Stack

### Backend
- **Language**: PHP 8.0+
- **Database**: MySQL 8.0 / MariaDB 10.5+
- **Architecture**: Custom MVC Framework
- **Dependencies**: PHPMailer, TCPDF, PhpSpreadsheet, Dotenv

### Frontend
- **HTML5/CSS3** with custom design system
- **JavaScript**: Vanilla JS (ES6+)
- **Design System**: Sci-Bono color palette with responsive components

---

## Installation

### Prerequisites

- PHP 8.0 or higher
- MySQL 8.0 or MariaDB 10.5+
- Apache with mod_rewrite enabled
- Composer

### Step 1: Clone/Download Project

```bash
cd /var/www/html
# Project should be in /var/www/html/Sci-Bono_TrainingSys
```

### Step 2: Install Dependencies

```bash
cd Sci-Bono_TrainingSys
composer install
```

### Step 3: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Edit .env and set your database password
nano .env
```

Update the following in `.env`:
```
DB_PASSWORD=your_mysql_password_here
```

### Step 4: Create Database

```bash
# Run migration script
php scripts/migrate.php
```

This will:
- Create the `sci_bono_tms` database
- Create all 8 core tables
- Set up indexes and foreign keys

### Step 5: Seed Initial Data

```bash
# Run seed script
php scripts/seed.php
```

This will populate:
- 6 roles (super_admin, admin, program_manager, organization_admin, trainer, learner)
- 19 permissions grouped by module
- Default super admin user

### Step 6: Set Permissions

```bash
# Ensure storage directories are writable
chmod -R 775 storage
```

### Step 7: Configure Apache

#### Option A: Virtual Host (Recommended)

Create `/etc/apache2/sites-available/sci-bono-tms.conf`:

```apache
<VirtualHost *:80>
    ServerName sci-bono-tms.local
    DocumentRoot /var/www/html/Sci-Bono_TrainingSys/public

    <Directory /var/www/html/Sci-Bono_TrainingSys/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sci-bono-tms-error.log
    CustomLog ${APACHE_LOG_DIR}/sci-bono-tms-access.log combined
</VirtualHost>
```

Enable the site:
```bash
sudo a2ensite sci-bono-tms
sudo systemctl reload apache2
```

Add to `/etc/hosts`:
```
127.0.0.1   sci-bono-tms.local
```

#### Option B: Subdirectory

If accessing via `http://localhost/Sci-Bono_TrainingSys`:
- Ensure mod_rewrite is enabled: `sudo a2enmod rewrite`
- Restart Apache: `sudo systemctl restart apache2`

### Step 8: Test Installation

Visit: `http://sci-bono-tms.local` or `http://localhost/Sci-Bono_TrainingSys`

Test database: `http://sci-bono-tms.local/test-db`

---

## Default Credentials

After seeding, you can login with:

- **Email**: admin@sci-bono.co.za
- **Password**: Admin@123

**⚠️ IMPORTANT**: Change the default password immediately after first login!

---

## Project Structure

```
Sci-Bono_TrainingSys/
├── public/              # Web root (Apache DocumentRoot)
│   ├── index.php        # Front controller
│   ├── .htaccess        # URL rewriting rules
│   └── assets/          # CSS, JS, images
├── src/                 # Application source code
│   ├── Core/            # Framework core (6 classes)
│   ├── Config/          # Configuration files
│   ├── Controllers/     # Request handlers
│   ├── Models/          # Data entities (future)
│   ├── Services/        # Business logic (future)
│   ├── Repositories/    # Data access (future)
│   ├── Middleware/      # Middleware (future)
│   ├── Helpers/         # Utility functions
│   └── Views/           # PHP templates
├── storage/             # Writable storage (775)
│   ├── logs/            # Application logs
│   ├── sessions/        # PHP sessions
│   ├── uploads/         # User uploads
│   ├── certificates/    # Generated certificates
│   └── backups/         # Database backups
├── database/            # Database management
│   ├── schema.sql       # Complete database schema
│   └── seeds/           # Seed data files
├── scripts/             # Utility scripts
│   ├── migrate.php      # Database migration
│   ├── seed.php         # Data seeding
│   └── backup.sh        # Database backup
└── vendor/              # Composer dependencies
```

---

## Database Schema

### Core Tables (8)

1. **organizations** - Client organizations and schools
2. **users** - All system users (learners, trainers, admins)
3. **roles** - RBAC roles
4. **permissions** - Granular permissions
5. **role_permissions** - Role-permission assignments
6. **user_roles** - User role assignments (with organization scoping)
7. **sessions** - PHP session storage
8. **activity_logs** - Audit trail

---

## Available Scripts

### Database Migration
```bash
php scripts/migrate.php
```

### Database Seeding
```bash
php scripts/seed.php
```

### Database Backup
```bash
./scripts/backup.sh
```
Backs up to `storage/backups/` with timestamp and compression.

---

## Configuration

All configuration is managed through `.env` file:

- **APP_NAME**: Application name
- **APP_ENV**: Environment (development, production)
- **APP_DEBUG**: Debug mode (true/false)
- **APP_URL**: Application base URL
- **APP_TIMEZONE**: Timezone (Africa/Johannesburg)
- **DB_***: Database credentials
- **SESSION_***: Session configuration
- **MAIL_***: Email configuration (future use)

---

## Design System

The system uses the Sci-Bono color palette:

- **Primary**: Deep Blue (#1a2332)
- **Secondary**: Electric Cyan (#00b5e2)
- **Accent**: Vibrant Orange (#ff6b35)
- **Dark**: Nearly Black (#0d0d0d)
- **Light**: Off-white (#f8f9fa)

**Fonts**:
- Display: Orbitron (headings, brand)
- Body: Inter (content, UI)

All design system variables are defined in `public/assets/css/main.css`.

---

## Development

### Requirements
- PHP 8.0+
- MySQL 8.0+ / MariaDB 10.5+
- Composer
- Apache with mod_rewrite

### Error Logging

Logs are stored in:
- `storage/logs/app.log` - Application logs
- `storage/logs/error.log` - Error logs
- `storage/logs/critical.log` - Critical errors

---

## Security Features

- **CSRF Protection**: Token validation via Session class
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Prevention**: HTML escaping on output
- **Session Security**: Httponly cookies, periodic ID regeneration
- **Password Hashing**: Bcrypt with cost 12
- **Security Headers**: X-Content-Type-Options, X-Frame-Options, X-XSS-Protection

---

## Testing

### Verify Installation

1. **Homepage**: Visit `/` - should display welcome page
2. **Database Test**: Visit `/test-db` - should return JSON with database stats
3. **Error Logs**: Check `storage/logs/` - should be empty or minimal
4. **Sessions**: Check `storage/sessions/` - should create session files

### Expected Database Counts

After seeding:
- Roles: 6
- Permissions: 19
- Users: 1 (super admin)
- Organizations: 0

---

## Roadmap

### ✅ Sprint 1 (Week 1-2): Foundation - COMPLETE
- Directory structure
- Composer dependencies
- Configuration system
- Database schema (8 tables)
- Core framework (6 classes)
- Front controller & routing
- Sample controllers & views
- Design system & assets

### 🔄 Sprint 2 (Week 2): Authentication - NEXT
- Auth.php, Validator.php
- Authentication middleware
- Login/register/password reset
- User services & repositories
- Email verification

### 📅 Future Sprints
- Course management
- Enrollment system
- Assessment system
- Progress tracking
- Reporting & analytics
- Certificate generation
- And more (see Documentation/EXECUTION_PLAN.md)

---

## Documentation

- **Full PRD**: `Documentation/PRD_Sci-Bono_TrainingSys.md` (4671 lines)
- **Design System**: `Documentation/design-system.html`
- **Execution Plan**: `Documentation/EXECUTION_PLAN.md` (20-week plan)
- **Project Guidelines**: `CLAUDE.md`

---

## Support

For issues or questions:
1. Check error logs in `storage/logs/`
2. Review database connection settings in `.env`
3. Ensure Apache mod_rewrite is enabled
4. Verify storage directory permissions (775)

---

## License

Copyright © 2025 Sci-Bono Discovery Centre. All rights reserved.

---

## Version

**Current Version**: 1.0.0
**Build**: 2025.11.28
**Status**: Foundation Phase Complete
