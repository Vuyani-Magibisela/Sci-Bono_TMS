<?php $layout = 'layouts/auth'; ?>

<div class="auth-card-header">
    <h1 class="auth-card-title">Welcome Back</h1>
    <p class="auth-card-subtitle">Sign in to your account to continue</p>
</div>

<div class="auth-card-body">
    <form action="<?= url('/auth/login') ?>" method="POST" class="auth-form">
        <?= csrf_field() ?>

        <!-- Email Field -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input <?= isset($_SESSION['_flash']['errors']['email']) ? 'input-error' : '' ?>"
                value="<?= e(old('email')) ?>"
                required
                autofocus
                placeholder="your@email.com"
            >
            <?php if (isset($_SESSION['_flash']['errors']['email'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['email'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Password Field -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input <?= isset($_SESSION['_flash']['errors']['password']) ? 'input-error' : '' ?>"
                required
                placeholder="Enter your password"
            >
            <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['password'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Forgot Password Link -->
        <div class="form-group-inline">
            <div></div>
            <a href="<?= url('/auth/forgot-password') ?>" class="link-primary">Forgot password?</a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">
            <span>Sign In</span>
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </form>
</div>

<div class="auth-card-footer">
    <p>Don't have an account? <a href="<?= url('/auth/register') ?>" class="link-primary">Create one</a></p>
</div>
