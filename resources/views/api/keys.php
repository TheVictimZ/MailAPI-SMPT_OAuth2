<?php
$keys = $keys ?? [];
$newKey = $_SESSION['new_api_key'] ?? null;
unset($_SESSION['new_api_key']);
?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-semibold text-white">API Keys</h2>
        <p class="text-dark-400 text-sm mt-1">Manage your API keys for programmatic access</p>
    </div>
    <a href="<?= base_url('api-keys/create') ?>" class="btn btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Generate Key
    </a>
</div>

<?php if ($newKey): ?>
    <div class="card bg-green-500/5 border-green-500/20 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h4 class="text-green-400 font-medium mb-2">New API Key Generated!</h4>
                <p class="text-dark-300 text-sm mb-4">Save these credentials now. The secret key won't be shown again.</p>
                
                <div class="space-y-3">
                    <div>
                        <label class="text-dark-400 text-xs">API Key</label>
                        <div class="flex gap-2 mt-1">
                            <input type="text" value="<?= e($newKey['api_key']) ?>" class="form-input font-mono text-sm" readonly>
                            <button onclick="copyToClipboard('<?= e($newKey['api_key']) ?>')" class="btn btn-secondary btn-sm">Copy</button>
                        </div>
                    </div>
                    <div>
                        <label class="text-dark-400 text-xs">Secret Key</label>
                        <div class="flex gap-2 mt-1">
                            <input type="text" value="<?= e($newKey['secret_key']) ?>" class="form-input font-mono text-sm" readonly>
                            <button onclick="copyToClipboard('<?= e($newKey['secret_key']) ?>')" class="btn btn-secondary btn-sm">Copy</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($keys)): ?>
    <div class="card text-center py-16">
        <div class="w-20 h-20 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-white mb-2">No API Keys Yet</h3>
        <p class="text-dark-400 mb-6 max-w-md mx-auto">
            Generate API keys to send emails programmatically from your applications.
        </p>
        <a href="<?= base_url('api-keys/create') ?>" class="btn btn-primary">
            Generate Your First Key
        </a>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>API Key</th>
                    <th>Requests</th>
                    <th>Rate Limit</th>
                    <th>Status</th>
                    <th>Last Used</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($keys as $key): ?>
                    <tr>
                        <td class="font-medium text-white"><?= e($key['name']) ?></td>
                        <td>
                            <code class="text-xs bg-dark-700 px-2 py-1 rounded font-mono"><?= e(substr($key['api_key'], 0, 12)) ?>...</code>
                        </td>
                        <td><?= format_number($key['requests_count']) ?></td>
                        <td><?= format_number($key['rate_limit']) ?>/hr</td>
                        <td>
                            <span class="badge <?= $key['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                                <?= $key['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="text-dark-400">
                            <?= $key['last_used_at'] ? time_ago($key['last_used_at']) : 'Never' ?>
                        </td>
                        <td>
                            <div class="flex gap-1">
                                <form action="<?= base_url('api-keys/regenerate/' . $key['id']) ?>" method="POST" onsubmit="return confirm('This will invalidate your current key. Continue?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-ghost text-primary-400" title="Regenerate">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                    </button>
                                </form>
                                <form action="<?= base_url('api-keys/delete/' . $key['id']) ?>" method="POST" onsubmit="return confirm('Are you sure?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-ghost text-red-400" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    });
}
</script>
