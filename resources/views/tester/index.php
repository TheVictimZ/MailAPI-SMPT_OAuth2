<?php
$providers = $providers ?? [];
$templates = $templates ?? [];
?>

<div class="max-w-3xl mx-auto">
    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-primary-500/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-white">Mail Tester</h2>
                <p class="text-dark-400 text-sm">Test your email configuration before going live</p>
            </div>
        </div>

        <?php if (empty($providers)): ?>
            <div class="alert alert-warning">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>You need to <a href="<?= base_url('mail') ?>" class="underline">add a mail provider</a> before testing.</span>
            </div>
        <?php else: ?>
            <form id="testForm" action="<?= base_url('tester/send') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="provider_id" class="form-label">Mail Provider</label>
                        <select id="provider_id" name="provider_id" class="form-input">
                            <option value="">Default Provider</option>
                            <?php foreach ($providers as $provider): ?>
                                <option value="<?= $provider['id'] ?>">
                                    <?= e($provider['name']) ?> (<?= e($provider['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="template_id" class="form-label">Template (Optional)</label>
                        <select id="template_id" name="template_id" class="form-input" onchange="loadTemplate(this.value)">
                            <option value="">Custom Message</option>
                            <?php foreach ($templates as $template): ?>
                                <option value="<?= $template['id'] ?>" data-subject="<?= e($template['subject']) ?>" data-body="<?= e($template['body']) ?>">
                                    <?= e($template['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="to" class="form-label">Recipient Email *</label>
                        <input type="email" id="to" name="to" class="form-input" placeholder="recipient@example.com" required>
                    </div>

                    <div>
                        <label for="to_name" class="form-label">Recipient Name</label>
                        <input type="text" id="to_name" name="to_name" class="form-input" placeholder="John Doe">
                    </div>
                </div>

                <div>
                    <label for="subject" class="form-label">Subject *</label>
                    <input type="text" id="subject" name="subject" class="form-input" placeholder="Test Email from Mail Service" value="Test Email from <?= APP_NAME ?>" required>
                </div>

                <div>
                    <label for="body" class="form-label">Message Body *</label>
                    <textarea id="body" name="body" rows="8" class="form-input" placeholder="Enter your email content here..." required><p>Hi {{name}},</p>

<p>This is a test email from <strong><?= APP_NAME ?></strong>.</p>

<p>If you received this email, your mail configuration is working correctly!</p>

<p>Best regards,<br>The <?= APP_NAME ?> Team</p></textarea>
                </div>

                <div id="variablesSection" class="hidden">
                    <label class="form-label">Template Variables</label>
                    <div id="variableFields" class="space-y-2"></div>
                    <input type="hidden" name="variables" id="variablesJson">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Send Test Email
                    </button>
                </div>
            </form>

            <div id="result" class="hidden mt-6"></div>
        <?php endif; ?>
    </div>
</div>

<script>
const templates = <?= json_encode(array_map(fn($t) => [
    'id' => $t['id'],
    'subject' => $t['subject'],
    'body' => $t['body'],
    'variables' => json_decode($t['variables'], true) ?? []
], $templates)) ?>;

function loadTemplate(id) {
    const subjectInput = document.getElementById('subject');
    const bodyInput = document.getElementById('body');
    const variablesSection = document.getElementById('variablesSection');
    const variableFields = document.getElementById('variableFields');

    if (!id) {
        variablesSection.classList.add('hidden');
        variableFields.innerHTML = '';
        return;
    }

    const template = templates.find(t => t.id == id);
    if (template) {
        subjectInput.value = template.subject;
        bodyInput.value = template.body;

        // Show variable fields
        if (template.variables && template.variables.length > 0) {
            variablesSection.classList.remove('hidden');
            variableFields.innerHTML = template.variables.map(v => `
                <div class="flex gap-2 items-center">
                    <label class="text-dark-400 text-sm w-24">{{${v}}}</label>
                    <input type="text" name="var_${v}" data-var="${v}" class="form-input flex-1" placeholder="Value for ${v}">
                </div>
            `).join('');
        } else {
            variablesSection.classList.add('hidden');
            variableFields.innerHTML = '';
        }
    }
}

document.getElementById('testForm')?.addEventListener('submit', function(e) {
    // Collect variables
    const vars = {};
    document.querySelectorAll('[data-var]').forEach(input => {
        vars[input.dataset.var] = input.value || input.placeholder.replace('Value for ', '');
    });
    document.getElementById('variablesJson').value = JSON.stringify(vars);
});
</script>
