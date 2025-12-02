<?php $layout = 'layouts/main'; ?>

<div class="container">
    <div class="dashboard-header">
        <h1>Welcome, <?= e($user['first_name']) ?>!</h1>
        <p class="text-muted">This is your dashboard. More features coming soon.</p>
    </div>

    <div class="grid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Profile</h5>
                <p class="card-text">Manage your account settings and profile information.</p>
                <a href="#" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Courses</h5>
                <p class="card-text">View your enrolled courses and progress.</p>
                <a href="#" class="btn btn-primary">View Courses</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Notifications</h5>
                <p class="card-text">Check your latest updates and announcements.</p>
                <a href="#" class="btn btn-secondary">View All</a>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <form action="<?= url('/auth/logout') ?>" method="POST">
             <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>
