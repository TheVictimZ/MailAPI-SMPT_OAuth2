<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?= base_url('api-keys') ?>" class="text-dark-400 hover:text-white text-sm inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to API Keys
        </a>
    </div>

    <div class="card">
        <h2 class="text-xl font-semibold text-white mb-6">Generate API Key</h2>

        <form action="<?= base_url('api-keys/store') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div>
                <label for="name" class="form-label">Key Name *</label>
                <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" class="form-input" placeholder="Production API Key" required>
                <p class="text-dark-500 text-xs mt-1">A descriptive name to identify this key</p>
            </div>

            <div>
                <label for="rate_limit" class="form-label">Rate Limit (requests/hour)</label>
                <input type="number" id="rate_limit" name="rate_limit" value="<?= e(old('rate_limit', '1000')) ?>" class="form-input" min="100" max="10000">
                <p class="text-dark-500 text-xs mt-1">Maximum number of API requests per hour (100-10,000)</p>
            </div>

            <div>
                <label class="form-label">Permissions</label>
                <div class="space-y-2 mt-2">
                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="permissions[]" value="send" checked class="w-4 h-4 rounded border-dark-600 bg-dark-700 text-primary-600 focus:ring-primary-500">
                        <span class="text-dark-200">Send emails</span>
                    </label>
                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="permissions[]" value="templates" checked class="w-4 h-4 rounded border-dark-600 bg-dark-700 text-primary-600 focus:ring-primary-500">
                        <span class="text-dark-200">Access templates</span>
                    </label>
                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="permissions[]" value="logs" checked class="w-4 h-4 rounded border-dark-600 bg-dark-700 text-primary-600 focus:ring-primary-500">
                        <span class="text-dark-200">View email logs</span>
                    </label>
                </div>
            </div>

            <div class="alert alert-info">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Your secret key will only be shown once after creation. Make sure to copy it immediately.</span>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Generate API Key
                </button>
                <a href="<?= base_url('api-keys') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
