<?php $layout = 'layouts/auth'; ?>

<div class="auth-card-header">
    <h1 class="auth-card-title">Reset Password</h1>
    <p class="auth-card-subtitle">Create a new secure password</p>
</div>

<div class="auth-card-body">
    <form action="<?= url('/auth/reset-password') ?>" method="POST" class="auth-form">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">

        <!-- Password Field -->
        <div class="form-group">
            <label for="password" class="form-label">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input <?= isset($_SESSION['_flash']['errors']['password']) ? 'input-error' : '' ?>"
                required
                autofocus
                placeholder="Min. 8 characters"
            >
            <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['password'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Confirm Password Field -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-input <?= isset($_SESSION['_flash']['errors']['password_confirmation']) ? 'input-error' : '' ?>"
                required
                placeholder="Re-enter new password"
            >
            <?php if (isset($_SESSION['_flash']['errors']['password_confirmation'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['password_confirmation'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">
            <span>Reset Password</span>
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </button>
    </form>
</div>

<div class="auth-card-footer">
    <p>Back to <a href="<?= url('/auth/login') ?>" class="link-primary">Sign in</a></p>
</div>
