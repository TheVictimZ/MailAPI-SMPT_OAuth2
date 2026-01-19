<?php $providers = $providers ?? []; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-semibold text-white">Your Mail Providers</h2>
        <p class="text-dark-400 text-sm mt-1">Connect your email accounts to start sending</p>
    </div>
    <div class="flex gap-2">
        <a href="<?= base_url('mail/connect/gmail') ?>" class="btn btn-secondary">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M5.266 9.765A7.084 7.084 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/>
                <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/>
                <path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21Z"/>
                <path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/>
            </svg>
            Gmail
        </a>
        <a href="<?= base_url('mail/connect/outlook') ?>" class="btn btn-secondary">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#0078D4" d="M0 0h11.377v11.372H0zm12.623 0H24v11.372H12.623zM0 12.623h11.377V24H0zm12.623 0H24V24H12.623z"/>
            </svg>
            Outlook
        </a>
        <a href="<?= base_url('mail/create') ?>" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            SMTP
        </a>
    </div>
</div>

<?php if (empty($providers)): ?>
    <div class="card text-center py-16">
        <div class="w-20 h-20 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-white mb-2">No Mail Providers Yet</h3>
        <p class="text-dark-400 mb-6 max-w-md mx-auto">
            Connect your Gmail, Outlook, or custom SMTP server to start sending emails through our platform.
        </p>
        <div class="flex items-center justify-center gap-3">
            <a href="<?= base_url('mail/connect/gmail') ?>" class="btn btn-primary">
                Connect Gmail
            </a>
            <a href="<?= base_url('mail/create') ?>" class="btn btn-secondary">
                Add SMTP Server
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($providers as $provider): ?>
            <div class="card card-hover">
                <div class="flex items-start justify-between mb-4">
                    <?php if ($provider['provider_type'] === 'gmail'): ?>
                        <div class="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" viewBox="0 0 24 24">
                                <path fill="#EA4335" d="M5.266 9.765A7.084 7.084 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/>
                                <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/>
                                <path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21Z"/>
                                <path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/>
                            </svg>
                        </div>
                    <?php elseif ($provider['provider_type'] === 'outlook'): ?>
                        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" viewBox="0 0 24 24">
                                <path fill="#0078D4" d="M0 0h11.377v11.372H0zm12.623 0H24v11.372H12.623zM0 12.623h11.377V24H0zm12.623 0H24V24H12.623z"/>
                            </svg>
                        </div>
                    <?php else: ?>
                        <div class="w-12 h-12 bg-primary-500/10 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex gap-1">
                        <?php if ($provider['is_default']): ?>
                            <span class="badge badge-primary">Default</span>
                        <?php endif; ?>
                        <span class="badge <?= $provider['status'] === 'active' ? 'badge-success' : ($provider['status'] === 'error' ? 'badge-danger' : 'badge-warning') ?>">
                            <?= ucfirst($provider['status']) ?>
                        </span>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-white mb-1"><?= e($provider['name']) ?></h3>
                <p class="text-dark-400 text-sm mb-4"><?= e($provider['email']) ?></p>
                
                <div class="text-dark-500 text-xs mb-4">
                    <?php if ($provider['last_sync_at']): ?>
                        Last used: <?= time_ago($provider['last_sync_at']) ?>
                    <?php else: ?>
                        Never used
                    <?php endif; ?>
                </div>

                <div class="flex gap-2 pt-4 border-t border-dark-700/50">
                    <a href="<?= base_url('mail/edit/' . $provider['id']) ?>" class="btn btn-sm btn-secondary flex-1">
                        Edit
                    </a>
                    <form action="<?= base_url('mail/delete/' . $provider['id']) ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this provider?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-ghost text-red-400 hover:text-red-300 hover:bg-red-500/10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
