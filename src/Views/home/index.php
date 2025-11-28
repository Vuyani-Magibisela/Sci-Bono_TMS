<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">
            Welcome to <span class="highlight">Sci-Bono TMS</span>
        </h1>
        <p class="hero-subtitle">
            Training Management System for 4IR Skills Development
        </p>
        <p class="hero-description">
            A comprehensive learning management platform designed to host, manage, and deliver
            training programs for both internal trainer development and external organizational clients.
        </p>

        <?php if (isset($environment) && $environment === 'development'): ?>
            <div class="dev-badge">
                <span class="badge badge-warning">Development Environment</span>
                <span class="badge badge-info">Version <?= e($version ?? '1.0.0') ?></span>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Grid -->
<section class="features">
    <h2 class="section-title">Foundation Status</h2>

    <div class="grid">
        <div class="card">
            <div class="card-icon card-icon-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <h3 class="card-title">User Management</h3>
            <p class="card-description">
                Database schema ready with 8 core tables: organizations, users, roles, permissions, and more.
            </p>
            <span class="badge badge-success">Database Ready</span>
        </div>

        <div class="card">
            <div class="card-icon card-icon-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
            </div>
            <h3 class="card-title">Core Framework</h3>
            <p class="card-description">
                Custom MVC framework with routing, database abstraction, session management, and request/response handling.
            </p>
            <span class="badge badge-success">Implemented</span>
        </div>

        <div class="card">
            <div class="card-icon card-icon-accent">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
            </div>
            <h3 class="card-title">Configuration</h3>
            <p class="card-description">
                Environment-based configuration, database migrations, seed data, and automated backup scripts.
            </p>
            <span class="badge badge-success">Configured</span>
        </div>

        <div class="card">
            <div class="card-icon card-icon-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
            </div>
            <h3 class="card-title">Next Phase</h3>
            <p class="card-description">
                Authentication system (login, registration, password reset), middleware, and user management interface.
            </p>
            <span class="badge badge-secondary">Pending</span>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="actions">
    <h2 class="section-title">Quick Actions</h2>

    <div class="action-buttons">
        <a href="<?= url('/test-db') ?>" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
            </svg>
            Test Database Connection
        </a>

        <a href="#" class="btn btn-secondary" onclick="alert('Authentication will be implemented in the next phase'); return false;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                <polyline points="10 17 15 12 10 7"></polyline>
                <line x1="15" y1="12" x2="3" y2="12"></line>
            </svg>
            Login (Coming Soon)
        </a>

        <a href="<?= url('/') ?>" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            Documentation
        </a>
    </div>
</section>

<!-- Info Box -->
<section class="info-box">
    <div class="info-content">
        <h3 class="info-title">Foundation Phase Complete</h3>
        <p class="info-text">
            The Sci-Bono TMS foundation has been successfully implemented. The system now has a working
            database, core framework, routing system, and configuration management. The next phase will
            implement user authentication and authorization.
        </p>
        <ul class="info-list">
            <li>✓ Database schema with 8 core tables</li>
            <li>✓ Custom MVC framework (Application, Router, Request, Response, Database, Session)</li>
            <li>✓ RBAC system with 6 roles and 19 permissions</li>
            <li>✓ Migration and seed scripts</li>
            <li>✓ Front controller with URL rewriting</li>
            <li>✓ Security headers and configuration</li>
        </ul>
    </div>
</section>
