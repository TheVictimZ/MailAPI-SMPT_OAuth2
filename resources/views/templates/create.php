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
        <h2 class="text-xl font-semibold text-white mb-6">Create Email Template</h2>

        <form action="<?= base_url('templates/store') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Template Name</label>
                    <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" class="form-input" placeholder="Welcome Email" required>
                </div>

                <div>
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-input">
                        <option value="general">General</option>
                        <option value="welcome">Welcome</option>
                        <option value="notification">Notification</option>
                        <option value="marketing">Marketing</option>
                        <option value="transactional">Transactional</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="subject" class="form-label">Email Subject</label>
                <input type="text" id="subject" name="subject" value="<?= e(old('subject')) ?>" class="form-input" placeholder="Welcome to {{company}}, {{name}}!" required>
                <p class="text-dark-500 text-xs mt-1">Use {{variable}} for dynamic content</p>
            </div>

            <div>
                <label for="body" class="form-label">Email Body (HTML)</label>
                <textarea id="body" name="body" rows="15" class="form-input font-mono text-sm" placeholder="<h1>Hello {{name}},</h1>&#10;&#10;<p>Welcome to our service...</p>" required><?= e(old('body')) ?></textarea>
                <p class="text-dark-500 text-xs mt-1">Supported variables: {{name}}, {{email}}, {{company}}, {{date}}, or any custom variable</p>
            </div>

            <div class="bg-dark-800/50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-dark-200 mb-3">Available Variables</h4>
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
                    Create Template
                </button>
                <a href="<?= base_url('templates') ?>" class="btn btn-secondary">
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
