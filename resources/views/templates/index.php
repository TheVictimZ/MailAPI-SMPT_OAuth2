<?php $templates = $templates ?? []; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-semibold text-white">Email Templates</h2>
        <p class="text-dark-400 text-sm mt-1">Create reusable email templates with dynamic variables</p>
    </div>
    <a href="<?= base_url('templates/create') ?>" class="btn btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Template
    </a>
</div>

<?php if (empty($templates)): ?>
    <div class="card text-center py-16">
        <div class="w-20 h-20 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-white mb-2">No Templates Yet</h3>
        <p class="text-dark-400 mb-6 max-w-md mx-auto">
            Create email templates with dynamic variables like {{name}} and {{email}} to personalize your messages.
        </p>
        <a href="<?= base_url('templates/create') ?>" class="btn btn-primary">
            Create Your First Template
        </a>
    </div>
<?php else: ?>
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($templates as $template): ?>
            <div class="card card-hover">
                <div class="flex items-start justify-between mb-3">
                    <span class="badge <?= $template['is_active'] ? 'badge-success' : 'badge-warning' ?>">
                        <?= $template['is_active'] ? 'Active' : 'Draft' ?>
                    </span>
                    <span class="text-dark-500 text-xs"><?= e($template['category']) ?></span>
                </div>

                <h3 class="text-lg font-semibold text-white mb-1"><?= e($template['name']) ?></h3>
                <p class="text-primary-400 text-sm mb-2"><?= e($template['subject']) ?></p>
                
                <?php
                $variables = json_decode($template['variables'], true) ?? [];
                if (!empty($variables)):
                ?>
                    <div class="flex flex-wrap gap-1 mb-4">
                        <?php foreach (array_slice($variables, 0, 3) as $var): ?>
                            <span class="text-xs bg-dark-700 text-dark-300 px-2 py-0.5 rounded">{{<?= e($var) ?>}}</span>
                        <?php endforeach; ?>
                        <?php if (count($variables) > 3): ?>
                            <span class="text-xs text-dark-500">+<?= count($variables) - 3 ?> more</span>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="text-dark-500 text-xs mb-4">No variables</p>
                <?php endif; ?>

                <p class="text-dark-500 text-xs mb-4">
                    Created: <?= format_date($template['created_at']) ?>
                </p>

                <div class="flex gap-2 pt-4 border-t border-dark-700/50">
                    <a href="<?= base_url('templates/edit/' . $template['id']) ?>" class="btn btn-sm btn-secondary flex-1">
                        Edit
                    </a>
                    <a href="<?= base_url('templates/preview/' . $template['id']) ?>" target="_blank" class="btn btn-sm btn-ghost">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>
                    <form action="<?= base_url('templates/delete/' . $template['id']) ?>" method="POST" onsubmit="return confirm('Are you sure?');">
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
