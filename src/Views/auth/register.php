<?php $layout = 'layouts/auth'; ?>

<div class="auth-card-header">
    <h1 class="auth-card-title">Create Account</h1>
    <p class="auth-card-subtitle">Join the Sci-Bono Training Platform</p>
</div>

<div class="auth-card-body">
    <form action="<?= url('/auth/register') ?>" method="POST" class="auth-form">
        <?= csrf_field() ?>

        <div class="form-row">
            <!-- First Name -->
            <div class="form-group half">
                <label for="first_name" class="form-label">First Name</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    class="form-input <?= isset($_SESSION['_flash']['errors']['first_name']) ? 'input-error' : '' ?>"
                    value="<?= e(old('first_name')) ?>"
                    required
                    autofocus
                >
                <?php if (isset($_SESSION['_flash']['errors']['first_name'])): ?>
                    <span class="form-error"><?= e($_SESSION['_flash']['errors']['first_name'][0]) ?></span>
                <?php endif; ?>
            </div>

            <!-- Last Name -->
            <div class="form-group half">
                <label for="last_name" class="form-label">Last Name</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    class="form-input <?= isset($_SESSION['_flash']['errors']['last_name']) ? 'input-error' : '' ?>"
                    value="<?= e(old('last_name')) ?>"
                    required
                >
                <?php if (isset($_SESSION['_flash']['errors']['last_name'])): ?>
                    <span class="form-error"><?= e($_SESSION['_flash']['errors']['last_name'][0]) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input <?= isset($_SESSION['_flash']['errors']['email']) ? 'input-error' : '' ?>"
                value="<?= e(old('email')) ?>"
                required
            >
            <?php if (isset($_SESSION['_flash']['errors']['email'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['email'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label for="phone" class="form-label">Phone Number (Optional)</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                class="form-input <?= isset($_SESSION['_flash']['errors']['phone']) ? 'input-error' : '' ?>"
                value="<?= e(old('phone')) ?>"
            >
            <?php if (isset($_SESSION['_flash']['errors']['phone'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['phone'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input <?= isset($_SESSION['_flash']['errors']['password']) ? 'input-error' : '' ?>"
                required
                placeholder="Min. 8 characters"
            >
            <?php if (isset($_SESSION['_flash']['errors']['password'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['password'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-input <?= isset($_SESSION['_flash']['errors']['password_confirmation']) ? 'input-error' : '' ?>"
                required
                placeholder="Re-enter password"
            >
            <?php if (isset($_SESSION['_flash']['errors']['password_confirmation'])): ?>
                <span class="form-error"><?= e($_SESSION['_flash']['errors']['password_confirmation'][0]) ?></span>
            <?php endif; ?>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">
            <span>Create Account</span>
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </form>
</div>

<div class="auth-card-footer">
    <p>Already have an account? <a href="<?= url('/auth/login') ?>" class="link-primary">Sign in</a></p>
</div>
