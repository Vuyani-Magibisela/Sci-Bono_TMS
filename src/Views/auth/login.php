<?php $layout = 'layouts/auth'; ?>

<div style="text-align: center;">
    <h1 class="card-title">Welcome Back</h1>
    <p class="card-desc">Sign in to your account to continue</p>
</div>

<div style="margin-top: var(--space-6);">
    <form action="<?= url('/auth/login') ?>" method="POST">
        <?= csrf_field() ?>

        <!-- Email Field -->
        <div class="form-group" style="margin-bottom: var(--space-4);">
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
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['email'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Password Field -->
        <div class="form-group" style="margin-bottom: var(--space-4);">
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
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['password'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Forgot Password Link -->
        <div style="text-align: right; margin-bottom: var(--space-6);">
            <a href="<?= url('/auth/forgot-password') ?>" style="font-size: var(--text-sm); color: var(--primary-blue); text-decoration: none;">Forgot password?</a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary" style="width: 100%;">
            Sign In
        </button>
    </form>
</div>

<div style="text-align: center; margin-top: var(--space-6);">
    <p style="font-size: var(--text-sm); color: var(--neutral-600);">Don't have an account? <a href="<?= url('/auth/register') ?>" style="color: var(--primary-blue); text-decoration: none;">Create one</a></p>
</div>
