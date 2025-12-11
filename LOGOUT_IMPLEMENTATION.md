# Logout Functionality Implementation

## Overview
Logout functionality has been added to all dashboards and authenticated pages in the Sci-Bono Training Management System.

## Main Layout Integration

### Automatic Logout Button
The main layout (`src/Views/layouts/main.php`) now includes:

1. **User Dropdown Menu** - Appears when user is logged in
   - Shows user's first name
   - Dropdown contains:
     - Profile link
     - Settings link
     - **Logout button** (red color, bottom of menu)

2. **Guest Navigation** - Appears when user is not logged in
   - Login link
   - Register link

### How It Works

The navigation automatically detects authentication status using:
```php
<?php if (auth()->check()): ?>
    <!-- Authenticated navigation with logout -->
<?php else: ?>
    <!-- Guest navigation with login/register -->
<?php endif; ?>
```

### Logout Button Location
- **Desktop**: Top-right corner in user dropdown menu
- **Mobile**: Same location (responsive)

## Logout Route

**URL:** `/auth/logout`
**Method:** POST (requires CSRF token)
**Controller:** `AuthController@logout`

### Example Logout Form
```php
<form method="POST" action="<?= url('/auth/logout') ?>">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-danger">
        Logout
    </button>
</form>
```

## Admin Navigation Component

For admin pages, an optional admin navigation component is available:

**File:** `src/Views/components/admin-nav.php`

### Features:
- Bootstrap 5 navbar with dark theme
- Admin-specific links (Users, Organizations, Reports, System Health)
- User info display
- Prominent logout button

### Usage in Admin Views:
```php
<?php $layout = 'layouts/main'; ?>

<!-- Include admin navigation -->
<?php include __DIR__ . '/../components/admin-nav.php'; ?>

<!-- Your admin page content -->
<div class="container-fluid py-4">
    <!-- ... -->
</div>
```

## Admin-Only Pages Security

All admin controllers now verify user roles in constructor:

```php
public function __construct()
{
    parent::__construct();

    // Require admin role
    if (!$this->auth->hasRole(['super_admin', 'admin'])) {
        redirect('/dashboard');
        exit;
    }
}
```

### Protected Controllers:
- `AdminController` - Dev status page
- `UserManagementController` - User management
- `OrganizationManagementController` - Organization management
- `SystemHealthController` - System monitoring
- `ReportsController` - Reports & analytics (also allows organization_manager)

## Navigation Links

### Admin Users See:
- Dashboard
- Users (admin only)
- Organizations (admin only)
- Reports (admin only)
- System Health (admin only)
- Courses
- User dropdown with logout

### Regular Users See:
- Dashboard
- Courses
- User dropdown with logout

### Guests See:
- Login
- Register

## CSS Styling

Dropdown navigation styles are in `public/assets/css/main.css`:
- Hover-triggered dropdown
- Smooth animations
- Mobile-responsive
- Red logout button with hover effect

## Testing Logout

1. **Login** as any user
2. Navigate to any page
3. **Hover** over your name in top-right corner
4. Click **Logout** button
5. Verify you're redirected to home page
6. Verify success message appears
7. Verify you can't access protected pages

## Troubleshooting

### Logout button not showing
- Check if `auth()->check()` returns true
- Verify user session is active
- Clear browser cache

### Logout redirects incorrectly
- Check `AuthController@logout` method
- Verify `AuthService::logout()` clears session

### Dropdown not working
- Ensure `main.css` is loaded
- Check browser console for JavaScript errors
- Verify CSS dropdown styles are applied

## Security Notes

1. **CSRF Protection**: All logout forms include `csrf_field()`
2. **POST Method**: Logout uses POST, not GET (prevents CSRF)
3. **Session Destruction**: `AuthService::logout()` destroys session completely
4. **Role Verification**: Admin pages check roles before rendering

## Helper Function: auth()

A global `auth()` helper function has been added to access authentication from anywhere:

**Location:** `src/Helpers/helpers.php`

**Usage:**
```php
// Check if user is authenticated
if (auth()->check()) {
    // User is logged in
}

// Check if user is a guest
if (auth()->guest()) {
    // User is not logged in
}

// Get current user data
$user = auth()->user();
echo $user['first_name'];

// Get user ID
$userId = auth()->id();

// Check user role
if (auth()->hasRole(['admin', 'super_admin'])) {
    // User has admin role
}
```

**Implementation:**
The `auth()` helper creates a singleton instance of the Auth class using the Application's Session and Database instances. This allows views and other code to access authentication state without needing dependency injection.

## Future Enhancements

- Add confirmation dialog for logout
- Track logout events in audit log
- Remember user's last page before logout
- Add "Stay logged in" option
