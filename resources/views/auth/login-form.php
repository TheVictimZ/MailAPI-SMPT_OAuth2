<h2 class="text-2xl font-bold text-white mb-2">Welcome back</h2>
<p class="text-dark-400 mb-6">Sign in to your account to continue</p>

<form action="<?= base_url('login') ?>" method="POST" class="space-y-5">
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

    <div>
        <div class="flex items-center justify-between mb-2">
            <label for="password" class="form-label mb-0">Password</label>
            <a href="<?= base_url('forgot-password') ?>" class="text-sm text-primary-400 hover:text-primary-300">
                Forgot password?
            </a>
        </div>
        <div class="relative">
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-input pr-12" 
                placeholder="••••••••"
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
    </div>

    <div class="flex items-center">
        <input 
            type="checkbox" 
            id="remember" 
            name="remember" 
            class="w-4 h-4 rounded border-dark-600 bg-dark-800 text-primary-600 focus:ring-primary-500 focus:ring-offset-dark-900"
        >
        <label for="remember" class="ml-2 text-sm text-dark-300">Remember me for 30 days</label>
    </div>

    <button type="submit" class="btn btn-primary w-full py-3">
        Sign In
    </button>
</form>

<div class="relative my-6">
    <div class="absolute inset-0 flex items-center">
        <div class="w-full border-t border-dark-700"></div>
    </div>
    <div class="relative flex justify-center text-sm">
        <span class="px-4 bg-dark-800/50 text-dark-400">Or continue with</span>
    </div>
</div>

<div class="grid grid-cols-2 gap-3">
    <a href="<?= base_url('mail/connect/gmail') ?>" class="btn btn-secondary">
        <svg class="w-5 h-5" viewBox="0 0 24 24">
            <path fill="#EA4335" d="M5.266 9.765A7.084 7.084 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/>
            <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/>
            <path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21Z"/>
            <path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/>
        </svg>
        Google
    </a>
    <a href="<?= base_url('mail/connect/outlook') ?>" class="btn btn-secondary">
        <svg class="w-5 h-5" viewBox="0 0 24 24">
            <path fill="#0078D4" d="M0 0h11.377v11.372H0zm12.623 0H24v11.372H12.623zM0 12.623h11.377V24H0zm12.623 0H24V24H12.623z"/>
        </svg>
        Microsoft
    </a>
</div>

<p class="text-center text-dark-400 text-sm mt-6">
    Don't have an account? 
    <a href="<?= base_url('register') ?>" class="text-primary-400 hover:text-primary-300 font-medium">
        Create one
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
