<?php $layout = 'layouts/auth'; ?>

<div style="text-align: center;">
    <h1 class="card-title">Create Account</h1>
    <p class="card-desc">Join the Sci-Bono Training Platform</p>
</div>

<div style="margin-top: var(--space-6);">
    <form action="<?= url('/auth/register') ?>" method="POST">
        <?= csrf_field() ?>

        <div style="display: flex; gap: var(--space-4); margin-bottom: var(--space-4);">
            <!-- First Name -->
            <div class="form-group" style="width: 50%;">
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
                    <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['first_name'][0]) ?></p>
                <?php endif; ?>
            </div>

            <!-- Last Name -->
            <div class="form-group" style="width: 50%;">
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
                    <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['last_name'][0]) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group" style="margin-bottom: var(--space-4);">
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
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['email'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Phone -->
        <div class="form-group" style="margin-bottom: var(--space-4);">
            <label for="phone" class="form-label">Phone Number (Optional)</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                class="form-input <?= isset($_SESSION['_flash']['errors']['phone']) ? 'input-error' : '' ?>"
                value="<?= e(old('phone')) ?>"
            >
            <?php if (isset($_SESSION['_flash']['errors']['phone'])): ?>
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['phone'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group" style="margin-bottom: var(--space-4);">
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
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['password'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Confirm Password -->
        <div class="form-group" style="margin-bottom: var(--space-6);">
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
                <p style="color: var(--secondary-red); font-size: var(--text-sm); margin-top: var(--space-1);"><?= e($_SESSION['_flash']['errors']['password_confirmation'][0]) ?></p>
            <?php endif; ?>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary" style="width: 100%;">
            Create Account
        </button>
    </form>
</div>

<div style="text-align: center; margin-top: var(--space-6);">
    <p style="font-size: var(--text-sm); color: var(--neutral-600);">Already have an account? <a href="<?= url('/auth/login') ?>" style="color: var(--primary-blue); text-decoration: none;">Sign in</a></p>
</div>
