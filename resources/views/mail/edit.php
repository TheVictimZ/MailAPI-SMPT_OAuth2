<?php
$provider = $provider ?? [];
$credentials = $credentials ?? [];
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?= base_url('mail') ?>" class="text-dark-400 hover:text-white text-sm inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Providers
        </a>
    </div>

    <div class="card">
        <h2 class="text-xl font-semibold text-white mb-6">Edit Mail Provider</h2>

        <form action="<?= base_url('mail/update/' . $provider['id']) ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div>
                <label for="name" class="form-label">Display Name</label>
                <input type="text" id="name" name="name" value="<?= e($provider['name'] ?? '') ?>" class="form-input" required>
            </div>

            <div>
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" value="<?= e($provider['email'] ?? '') ?>" class="form-input bg-dark-700" readonly disabled>
                <p class="text-dark-500 text-xs mt-1">Email cannot be changed after creation</p>
            </div>

            <?php if ($provider['provider_type'] === 'smtp'): ?>
                <hr class="border-dark-700">
                <h3 class="text-lg font-medium text-white">SMTP Settings</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="host" class="form-label">SMTP Host</label>
                        <input type="text" id="host" name="host" value="<?= e($credentials['host'] ?? '') ?>" class="form-input">
                    </div>

                    <div>
                        <label for="port" class="form-label">SMTP Port</label>
                        <input type="number" id="port" name="port" value="<?= e($credentials['port'] ?? 587) ?>" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="username" class="form-label">SMTP Username</label>
                        <input type="text" id="username" name="username" value="<?= e($credentials['username'] ?? '') ?>" class="form-input">
                    </div>

                    <div>
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Leave blank to keep current">
                    </div>
                </div>

                <div>
                    <label for="encryption" class="form-label">Encryption</label>
                    <select id="encryption" name="encryption" class="form-input">
                        <option value="tls" <?= ($credentials['encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                        <option value="ssl" <?= ($credentials['encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                        <option value="" <?= empty($credentials['encryption']) ? 'selected' : '' ?>>None</option>
                    </select>
                </div>
            <?php else: ?>
                <div class="bg-dark-800/50 rounded-lg p-4">
                    <p class="text-dark-400 text-sm">
                        This is an OAuth-connected provider. To update credentials, disconnect and reconnect.
                    </p>
                </div>
            <?php endif; ?>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    Update Provider
                </button>
                <a href="<?= base_url('mail') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
