<?php $template = $template ?? []; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="<?= base_url('templates') ?>" class="text-dark-400 hover:text-white text-sm inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Templates
        </a>
    </div>

    <div class="card">
        <h2 class="text-xl font-semibold text-white mb-6">Edit Template</h2>

        <form action="<?= base_url('templates/update/' . $template['id']) ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Template Name</label>
                    <input type="text" id="name" name="name" value="<?= e($template['name'] ?? '') ?>" class="form-input" required>
                </div>

                <div>
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-input">
                        <?php
                        $categories = ['general', 'welcome', 'notification', 'marketing', 'transactional'];
                        foreach ($categories as $cat):
                        ?>
                            <option value="<?= $cat ?>" <?= ($template['category'] ?? '') === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="subject" class="form-label">Email Subject</label>
                <input type="text" id="subject" name="subject" value="<?= e($template['subject'] ?? '') ?>" class="form-input" required>
            </div>

            <div>
                <label for="body" class="form-label">Email Body (HTML)</label>
                <textarea id="body" name="body" rows="15" class="form-input font-mono text-sm" required><?= e($template['body'] ?? '') ?></textarea>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_active" name="is_active" class="w-4 h-4 rounded border-dark-600 bg-dark-700 text-primary-600 focus:ring-primary-500" <?= ($template['is_active'] ?? true) ? 'checked' : '' ?>>
                <label for="is_active" class="text-dark-200">Active</label>
            </div>

            <div class="bg-dark-800/50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-dark-200 mb-3">Insert Variable</h4>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="insertVariable('name')" class="text-xs bg-dark-700 hover:bg-dark-600 text-dark-300 px-3 py-1.5 rounded transition-colors">
                        {{name}}
                    </button>
                    <button type="button" onclick="insertVariable('email')" class="text-xs bg-dark-700 hover:bg-dark-600 text-dark-300 px-3 py-1.5 rounded transition-colors">
                        {{email}}
                    </button>
                    <button type="button" onclick="insertVariable('company')" class="text-xs bg-dark-700 hover:bg-dark-600 text-dark-300 px-3 py-1.5 rounded transition-colors">
                        {{company}}
                    </button>
                    <button type="button" onclick="insertVariable('date')" class="text-xs bg-dark-700 hover:bg-dark-600 text-dark-300 px-3 py-1.5 rounded transition-colors">
                        {{date}}
                    </button>
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    Update Template
                </button>
                <a href="<?= base_url('templates/preview/' . $template['id']) ?>" target="_blank" class="btn btn-secondary">
                    Preview
                </a>
                <a href="<?= base_url('templates') ?>" class="btn btn-ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function insertVariable(variable) {
    const body = document.getElementById('body');
    const pos = body.selectionStart;
    const text = body.value;
    const insert = '{{' + variable + '}}';
    body.value = text.slice(0, pos) + insert + text.slice(pos);
    body.focus();
    body.setSelectionRange(pos + insert.length, pos + insert.length);
}
</script>
