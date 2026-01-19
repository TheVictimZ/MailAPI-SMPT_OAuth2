<h2 class="text-2xl font-bold text-white mb-2">Create an account</h2>
<p class="text-dark-400 mb-6">Get started with <?= APP_NAME ?> today</p>

<form action="<?= base_url('register') ?>" method="POST" class="space-y-5">
    <?= csrf_field() ?>
    
    <div>
        <label for="name" class="form-label">Full Name</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="<?= e(old('name')) ?>"
            class="form-input" 
            placeholder="John Doe"
            required
            autofocus
        >
    </div>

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
        >
    </div>

    <div>
        <label for="password" class="form-label">Password</label>
        <div class="relative">
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-input pr-12" 
                placeholder="••••••••"
                minlength="8"
                required
            >
            <button 
                type="button" 
                onclick="togglePassword(this)"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-dark-400 hover:text-dark-200 transition-colors"
            >
                <svg class="w-5 h-5 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg class="w-5 h-5 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            </button>
        </div>
        <p class="text-dark-500 text-xs mt-1.5">Must be at least 8 characters</p>
    </div>

    <div>
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input 
            type="password" 
            id="password_confirmation" 
            name="password_confirmation" 
            class="form-input" 
            placeholder="••••••••"
            required
        >
    </div>

    <div class="flex items-start">
        <input 
            type="checkbox" 
            id="terms" 
            name="terms" 
            class="w-4 h-4 mt-0.5 rounded border-dark-600 bg-dark-800 text-primary-600 focus:ring-primary-500 focus:ring-offset-dark-900"
            required
        >
        <label for="terms" class="ml-2 text-sm text-dark-300">
            I agree to the 
            <a href="#" class="text-primary-400 hover:text-primary-300">Terms of Service</a> 
            and 
            <a href="#" class="text-primary-400 hover:text-primary-300">Privacy Policy</a>
        </label>
    </div>

    <button type="submit" class="btn btn-primary w-full py-3">
        Create Account
    </button>
</form>

<p class="text-center text-dark-400 text-sm mt-6">
    Already have an account? 
    <a href="<?= base_url('login') ?>" class="text-primary-400 hover:text-primary-300 font-medium">
        Sign in
    </a>
</p>

<script>
function togglePassword(button) {
    const input = button.parentElement.querySelector('input');
    const eyeOpen = button.querySelector('.eye-open');
    const eyeClosed = button.querySelector('.eye-closed');
    
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}
</script>
