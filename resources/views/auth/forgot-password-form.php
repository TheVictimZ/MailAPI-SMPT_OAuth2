<h2 class="text-2xl font-bold text-white mb-2">Forgot password?</h2>
<p class="text-dark-400 mb-6">No worries, we'll send you reset instructions.</p>

<form action="<?= base_url('forgot-password') ?>" method="POST" class="space-y-5">
    <?= csrf_field() ?>
    
    <div>
        <label for="email" class="form-label">Email Address</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="<?= e(old('email')) ?>"
            class="form-input" 
            placeholder="you@example.com"
            required
            autofocus
        >
    </div>

    <button type="submit" class="btn btn-primary w-full py-3">
        Reset Password
    </button>
</form>

<a href="<?= base_url('login') ?>" class="flex items-center justify-center gap-2 text-dark-400 hover:text-dark-200 text-sm mt-6 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Back to sign in
</a>
