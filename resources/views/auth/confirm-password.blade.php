<x-guest-layout>
    <h1 class="auth__title">Confirm your password</h1>
    <p class="auth__sub">This is a secure area. Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="auth__form">
        @csrf

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">
            <x-icon name="shield" /> Confirm
        </button>
    </form>
</x-guest-layout>
