<x-guest-layout>
    <h1 class="auth__title">Choose a new password</h1>
    <p class="auth__sub">Make it long, unique and something you haven't used before.</p>

    <form method="POST" action="{{ route('password.store') }}" class="auth__form">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        @include('layouts.partials.alerts')

        <div class="field">
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('New password')" />
            <x-text-input id="password" type="password" name="password" placeholder="New password" required autocomplete="new-password" />
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" :value="__('Confirm new password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat new password" required autocomplete="new-password" />
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">
            <x-icon name="lock" /> Reset password
        </button>
    </form>
</x-guest-layout>
