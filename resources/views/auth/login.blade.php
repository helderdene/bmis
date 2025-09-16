<x-guest-layout>
    <!-- Session Status Alert -->
    @if (session('status'))
        <div class="bmis-alert-success mb-6">
            <div class="bmis-alert-title">Success</div>
            <div class="bmis-alert-message">{{ session('status') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="bmis-input-group">
            <label for="email" class="bmis-label bmis-label-required">
                <svg class="w-4 h-4 text-gov-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                </svg>
                Email Address
            </label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                class="bmis-input @error('email') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror" 
                placeholder="Enter your email address"
                required 
                autofocus 
                autocomplete="username"
            />
            @error('email')
                <div class="bmis-help-text text-red-600 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="bmis-input-group">
            <label for="password" class="bmis-label bmis-label-required">
                <svg class="w-4 h-4 text-gov-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Password
            </label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                class="bmis-input @error('password') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror" 
                placeholder="Enter your password"
                required 
                autocomplete="current-password"
            />
            @error('password')
                <div class="bmis-help-text text-red-600 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center cursor-pointer">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember" 
                    class="w-4 h-4 text-gov-primary-600 border-gray-300 rounded focus:ring-gov-primary-500 focus:ring-2"
                >
                <span class="ml-2 text-sm text-gray-600 font-medium">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a 
                    href="{{ route('password.request') }}" 
                    class="text-sm text-gov-primary-600 hover:text-gov-primary-800 font-medium hover:underline transition-colors duration-200"
                >
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="space-y-4">
            <button type="submit" class="bmis-btn-primary w-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Access System
            </button>
            
            <!-- Additional Security Info -->
            <div class="text-center">
                <div class="flex items-center justify-center space-x-2 text-xs text-gray-500">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                    <span>Your session will be secured with government-grade encryption</span>
                </div>
            </div>
        </div>
    </form>
</x-guest-layout>
