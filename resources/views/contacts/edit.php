<?php
$contact = $contact ?? [];
$tags = is_array($contact['tags'] ?? []) ? implode(', ', $contact['tags']) : '';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?= base_url('contacts') ?>" class="text-dark-400 hover:text-white text-sm inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Contacts
        </a>
    </div>

    <div class="card">
        <h2 class="text-xl font-semibold text-white mb-6">Edit Contact</h2>

        <form action="<?= base_url('contacts/update/' . $contact['id']) ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" id="name" name="name" value="<?= e($contact['name'] ?? '') ?>" class="form-input" required>
                </div>

                <div>
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" id="email" name="email" value="<?= e($contact['email'] ?? '') ?>" class="form-input" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="company" class="form-label">Company</label>
                    <input type="text" id="company" name="company" value="<?= e($contact['company'] ?? '') ?>" class="form-input">
                </div>

                <div>
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?= e($contact['phone'] ?? '') ?>" class="form-input">
                </div>
            </div>

            <div>
                <label for="tags" class="form-label">Tags</label>
                <input type="text" id="tags" name="tags" value="<?= e($tags) ?>" class="form-input">
                <p class="text-dark-500 text-xs mt-1">Separate tags with commas</p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    Update Contact
                </button>
                <a href="<?= base_url('contacts') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
