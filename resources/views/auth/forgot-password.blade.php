<x-guest-layout>
    <h1 class="auth__title">Reset your password</h1>
    <p class="auth__sub">Enter your account email and we'll send you a secure reset link.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="auth__form">
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@college.edu" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">
            <x-icon name="mail" /> Email reset link
        </button>
    </form>

    <div class="auth__register">
        <p>Remembered it?</p>
        <a href="{{ route('login') }}" class="auth__link">Back to login</a>
    </div>
</x-guest-layout>
