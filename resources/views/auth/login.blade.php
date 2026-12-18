<x-guest-layout>
    <h1 class="auth__title">Welcome back</h1>
    <p class="auth__sub">Log in to your CampusPlace workspace.</p>

    <div class="demo mt-6">
        <div class="demo__head">
            <span class="demo__title">Quick demo access</span>
            <span class="demo__note">One click · no password</span>
        </div>
        <div class="demo-grid">
            <a href="{{ route('demo.login', 'super_admin') }}" class="demo-btn demo-btn--super">
                <span class="dot"></span>
                <span class="demo-btn__role">Super Admin</span>
                <x-icon name="arrow-right" />
            </a>
            <a href="{{ route('demo.login', 'college_admin') }}" class="demo-btn demo-btn--college">
                <span class="dot"></span>
                <span class="demo-btn__role">College Admin</span>
                <x-icon name="arrow-right" />
            </a>
            <a href="{{ route('demo.login', 'student') }}" class="demo-btn demo-btn--student">
                <span class="dot"></span>
                <span class="demo-btn__role">Student</span>
                <x-icon name="arrow-right" />
            </a>
            <a href="{{ route('demo.login', 'company') }}" class="demo-btn demo-btn--company">
                <span class="dot"></span>
                <span class="demo-btn__role">Company</span>
                <x-icon name="arrow-right" />
            </a>
        </div>
    </div>

    <div class="auth__divider">or continue with email</div>

    @if (session('error'))
        <div class="alert alert--error" role="alert">
            <x-icon name="alert" />
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth__form">
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@college.edu" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="auth__row">
            <label for="remember_me" class="checkbox">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth__link" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">
            <x-icon name="logout" /> Log in
        </button>
    </form>

    <div class="auth__register">
        <p>New to CampusPlace?</p>
        <a href="{{ route('register') }}" class="btn btn--block">Create a new account</a>
    </div>
</x-guest-layout>
