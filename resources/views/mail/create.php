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
        <h2 class="text-xl font-semibold text-white mb-6">Add SMTP Provider</h2>

        <form action="<?= base_url('mail/store') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Display Name</label>
                    <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" class="form-input" placeholder="My SMTP Server" required>
                </div>

                <div>
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" class="form-input" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="host" class="form-label">SMTP Host</label>
                    <input type="text" id="host" name="host" value="<?= e(old('host', 'smtp.gmail.com')) ?>" class="form-input" placeholder="smtp.gmail.com" required>
                </div>

                <div>
                    <label for="port" class="form-label">SMTP Port</label>
                    <input type="number" id="port" name="port" value="<?= e(old('port', '587')) ?>" class="form-input" placeholder="587" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="username" class="form-label">SMTP Username</label>
                    <input type="text" id="username" name="username" value="<?= e(old('username')) ?>" class="form-input" placeholder="you@example.com" required>
                </div>

                <div>
                    <label for="password" class="form-label">SMTP Password / App Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
            </div>

            <div>
                <label for="encryption" class="form-label">Encryption</label>
                <select id="encryption" name="encryption" class="form-input">
                    <option value="tls" <?= old('encryption') === 'tls' ? 'selected' : '' ?>>TLS</option>
                    <option value="ssl" <?= old('encryption') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                    <option value="" <?= old('encryption') === '' ? 'selected' : '' ?>>None</option>
                </select>
            </div>

            <div class="bg-dark-800/50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-dark-200 mb-2">Common SMTP Settings</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-dark-400">
                    <div>
                        <p class="font-medium text-dark-300">Gmail</p>
                        <p>Host: smtp.gmail.com</p>
                        <p>Port: 587 (TLS) or 465 (SSL)</p>
                    </div>
                    <div>
                        <p class="font-medium text-dark-300">Outlook</p>
                        <p>Host: smtp-mail.outlook.com</p>
                        <p>Port: 587 (TLS)</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    Add Provider
                </button>
                <a href="<?= base_url('mail') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
