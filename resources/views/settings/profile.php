<?php
$user = $user ?? user();
$settings = $settings ?? [];
?>

<div class="max-w-2xl mx-auto">
    <!-- Settings Navigation -->
    <div class="flex gap-2 mb-6">
        <a href="<?= base_url('settings/profile') ?>" class="btn <?= is_active('settings/profile') ? 'btn-primary' : 'btn-secondary' ?>">
            Profile
        </a>
        <a href="<?= base_url('settings/password') ?>" class="btn <?= is_active('settings/password') ? 'btn-primary' : 'btn-secondary' ?>">
            Password
        </a>
        <a href="<?= base_url('mail') ?>" class="btn btn-secondary">
            Mail Providers
        </a>
    </div>

    <div class="card">
        <h2 class="text-xl font-semibold text-white mb-6">Profile Information</h2>

        <form action="<?= base_url('settings/profile') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div class="flex items-center gap-6 mb-6">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-white"><?= e($user['name']) ?></h3>
                    <p class="text-dark-400 text-sm"><?= e($user['email']) ?></p>
                    <p class="text-dark-500 text-xs mt-1">Member since <?= format_date($user['created_at']) ?></p>
                </div>
            </div>

            <div>
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" class="form-input" required>
            </div>

            <div>
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" class="form-input" required>
            </div>

            <div class="pt-4">
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Theme Settings -->
    <div class="card mt-6">
        <h2 class="text-xl font-semibold text-white mb-6">Preferences</h2>

        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-dark-800/50 rounded-lg">
                <div>
                    <h4 class="text-white font-medium">Dark Mode</h4>
                    <p class="text-dark-400 text-sm">Use dark theme for the interface</p>
                </div>
                <button onclick="toggleTheme()" class="w-12 h-6 bg-primary-600 rounded-full relative transition-colors">
                    <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform dark:translate-x-6"></span>
                </button>
            </div>

            <div class="flex items-center justify-between p-4 bg-dark-800/50 rounded-lg">
                <div>
                    <h4 class="text-white font-medium">Email Notifications</h4>
                    <p class="text-dark-400 text-sm">Receive notifications about important events</p>
                </div>
                <input type="checkbox" checked class="w-5 h-5 rounded border-dark-600 bg-dark-700 text-primary-600 focus:ring-primary-500">
            </div>
        </div>
    </div>
</div>

<script>
function toggleTheme() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
}
</script>
