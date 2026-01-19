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
        <h2 class="text-xl font-semibold text-white mb-6">Change Password</h2>

        <form action="<?= base_url('settings/password') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div>
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-input" required>
            </div>

            <div>
                <label for="password" class="form-label">New Password</label>
                <input type="password" id="password" name="password" class="form-input" minlength="8" required>
                <p class="text-dark-500 text-xs mt-1">Must be at least 8 characters</p>
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
            </div>

            <div class="pt-4">
                <button type="submit" class="btn btn-primary">
                    Change Password
                </button>
            </div>
        </form>
    </div>
</div>
