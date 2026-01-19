<?php
$contacts = $contacts ?? [];
$search = $search ?? '';
?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-semibold text-white">Contacts</h2>
        <p class="text-dark-400 text-sm mt-1">Manage your contact list</p>
    </div>
    <div class="flex gap-2">
        <button onclick="document.getElementById('importModal').classList.remove('hidden')" class="btn btn-secondary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            Import
        </button>
        <a href="<?= base_url('contacts/export') ?>" class="btn btn-secondary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export
        </a>
        <a href="<?= base_url('contacts/create') ?>" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Contact
        </a>
    </div>
</div>

<!-- Search -->
<div class="mb-6">
    <form action="<?= base_url('contacts') ?>" method="GET" class="flex gap-2">
        <div class="relative flex-1 max-w-md">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search contacts..." class="form-input pl-10">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if ($search): ?>
            <a href="<?= base_url('contacts') ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php if (empty($contacts)): ?>
    <div class="card text-center py-16">
        <div class="w-20 h-20 bg-dark-700 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-dark-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <?php if ($search): ?>
            <h3 class="text-xl font-semibold text-white mb-2">No Results Found</h3>
            <p class="text-dark-400 mb-6">No contacts match your search.</p>
            <a href="<?= base_url('contacts') ?>" class="btn btn-secondary">Clear Search</a>
        <?php else: ?>
            <h3 class="text-xl font-semibold text-white mb-2">No Contacts Yet</h3>
            <p class="text-dark-400 mb-6 max-w-md mx-auto">
                Add contacts to quickly send emails to your recipients.
            </p>
            <a href="<?= base_url('contacts/create') ?>" class="btn btn-primary">
                Add Your First Contact
            </a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <?php $tags = is_string($contact['tags'] ?? '') ? json_decode($contact['tags'], true) : ($contact['tags'] ?? []); ?>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-primary-500/20 rounded-full flex items-center justify-center text-primary-400 text-sm font-medium">
                                    <?= strtoupper(substr($contact['name'], 0, 1)) ?>
                                </div>
                                <span class="font-medium text-white"><?= e($contact['name']) ?></span>
                            </div>
                        </td>
                        <td><?= e($contact['email']) ?></td>
                        <td class="text-dark-400"><?= e($contact['company'] ?? '-') ?></td>
                        <td>
                            <?php if (!empty($tags)): ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                                        <span class="text-xs bg-dark-700 text-dark-300 px-2 py-0.5 rounded"><?= e($tag) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($tags) > 2): ?>
                                        <span class="text-xs text-dark-500">+<?= count($tags) - 2 ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-dark-500">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="flex gap-1">
                                <a href="<?= base_url('contacts/edit/' . $contact['id']) ?>" class="btn btn-sm btn-ghost" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </a>
                                <form action="<?= base_url('contacts/delete/' . $contact['id']) ?>" method="POST" onsubmit="return confirm('Are you sure?');">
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

<!-- Import Modal -->
<div id="importModal" class="modal hidden">
    <div class="modal-backdrop" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
    <div class="modal-content">
        <h3 class="text-lg font-semibold text-white mb-4">Import Contacts</h3>
        <form action="<?= base_url('contacts/import') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <p class="text-dark-400 text-sm mb-4">
                Upload a CSV file with columns: Name, Email, Company, Phone
            </p>
            <input type="file" name="file" accept=".csv" class="form-input mb-4" required>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Import</button>
            </div>
        </form>
    </div>
</div>
