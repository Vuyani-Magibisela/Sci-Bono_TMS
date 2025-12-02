<?php $layout = 'layouts/auth'; ?>

<div class="auth-card-header">
    <h1 class="auth-card-title">Forgot Password</h1>
    <p class="auth-card-subtitle">Enter your email to receive a reset link</p>
</div>

<div class="auth-card-body">
    <form action="<?= url('/auth/forgot-password') ?>" method="POST" class="auth-form">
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

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">
            <span>Send Reset Link</span>
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </button>
    </form>
</div>

<div class="auth-card-footer">
    <p>Remember your password? <a href="<?= url('/auth/login') ?>" class="link-primary">Sign in</a></p>
</div>
